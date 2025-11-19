<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // For customers to view their own orders
    public function index()
    {
        // Get orders with relationships loaded for better performance
        $orders = Order::where('user_id', Auth::id())
            ->with(['orderItems.product', 'store'])
            ->latest()
            ->get();
            
        // Get the store if user is associated with one (for navbar)
        $store = Store::where('seller_id', Auth::id())->first();
        
        return view('orders.index', compact('orders', 'store'));
    }

    public function show(Order $order)
    {
        // Check if the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Load relationships
        $order->load(['orderItems.product', 'store']);
        
        return view('orders.show', compact('order'));
    }

    // Track order status - public method for order tracking
    public function track(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id'
        ]);

        $order = Order::with(['orderItems.product', 'store'])->findOrFail($request->order_id);
        
        // Check if user owns this order
        if ($order->user_id !== Auth::id()) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        return response()->json([
            'order' => $order,
            'status' => $order->status,
            'created_at' => $order->created_at->format('M d, Y \a\t g:i A'),
            'updated_at' => $order->updated_at->format('M d, Y \a\t g:i A')
        ]);
    }

    // Filter orders by status
    public function filterByStatus(Request $request)
    {
        $status = $request->get('status');
        
        $query = Order::where('user_id', Auth::id())
            ->with(['orderItems.product', 'store'])
            ->latest();
            
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        
        $orders = $query->get();
        
        return response()->json(['orders' => $orders]);
    }

    // For sellers to view orders for their stores
    public function sellerOrders()
    {
        // Get all stores owned by the seller
        $stores = Store::where('seller_id', Auth::guard('seller')->id())->pluck('id');
        
        // Get orders that contain products from these stores
        $orders = Order::whereHas('orderItems', function($query) use ($stores) {
            $query->whereHas('product', function($q) use ($stores) {
                $q->whereIn('store_id', $stores);
            });
        })->with(['orderItems.product', 'user', 'store'])->latest()->get();
        
        return view('seller.orders.index', compact('orders'));
    }

    public function sellerShowOrder(Order $order)
    {
        // Get all stores owned by the seller
        $stores = Store::where('seller_id', Auth::guard('seller')->id())->pluck('id');
        
        // Check if this order contains any products from the seller's stores
        $hasProducts = $order->orderItems()->whereHas('product', function($query) use ($stores) {
            $query->whereIn('store_id', $stores);
        })->exists();
        
        if (!$hasProducts) {
            abort(403, 'Unauthorized action.');
        }
        
        // Load only products from this seller's stores
        $sellerItems = $order->orderItems()->whereHas('product', function($query) use ($stores) {
            $query->whereIn('store_id', $stores);
        })->with('product')->get();
        
        return view('seller.orders.show', compact('order', 'sellerItems'));
    }

    // Update order status by seller
    public function updateStatus(Request $request, Order $order)
    {
        // Get all stores owned by the seller
        $stores = Store::where('seller_id', Auth::guard('seller')->id())->pluck('id');
        
        // Check if this order contains any products from the seller's stores
        $hasProducts = $order->orderItems()->whereHas('product', function($query) use ($stores) {
            $query->whereIn('store_id', $stores);
        })->exists();
        
        if (!$hasProducts) {
            abort(403, 'Unauthorized action.');
        }

        // Validate the status
        $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'processing', 'shipped', 'delivered', 'cancelled'])
            ]
        ]);

        // Update the order status
        $order->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    // Bulk update order status
    public function bulkUpdateStatus(Request $request)
    {
        // Get all stores owned by the seller
        $stores = Store::where('seller_id', Auth::guard('seller')->id())->pluck('id');

        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
            'status' => [
                'required',
                Rule::in(['pending', 'processing', 'shipped', 'delivered', 'cancelled'])
            ]
        ]);

        // Get orders that belong to this seller
        $orders = Order::whereIn('id', $request->order_ids)
            ->whereHas('orderItems', function($query) use ($stores) {
                $query->whereHas('product', function($q) use ($stores) {
                    $q->whereIn('store_id', $stores);
                });
            })->get();

        // Update status for each order
        foreach ($orders as $order) {
            $order->update([
                'status' => $request->status,
                'updated_at' => now()
            ]);
        }

        return redirect()->back()->with('success', count($orders) . ' orders updated successfully!');
    }

    // Get order status options for forms
    public function getStatusOptions()
    {
        return [
            'pending' => 'Pending',
            'processing' => 'Processing', 
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled'
        ];
    }

    // Get order statistics for dashboard
    public function getOrderStats()
    {
        $userId = Auth::id();
        
        $stats = [
            'total_orders' => Order::where('user_id', $userId)->count(),
            'total_spent' => Order::where('user_id', $userId)->where('status', 'delivered')->sum('total_price'),
            'pending_orders' => Order::where('user_id', $userId)->where('status', 'pending')->count(),
            'completed_orders' => Order::where('user_id', $userId)->whereIn('status', ['delivered', 'completed'])->count(),
        ];
        
        return response()->json($stats);
    }
}