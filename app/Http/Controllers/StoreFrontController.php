<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreFrontController extends Controller
{


    /**
     * Display a store and its products
     */
    public function show($id)
    {
        $store = Store::with(['products.category'])->findOrFail($id);

        session(['store_id' => $id]);

        logger('Saved store_id to session: ' . $id); // Debug log

        return view('store.show', compact('store'));
    }

    /**
     * Add product to cart
     */
    public function addToCart(Request $request, $productId)
    {
        $product = Product::with('category')->findOrFail($productId);

        // Initialize cart if it doesn't exist
        if (!session()->has('cart')) {
            session()->put('cart', []);
        }

        $cart = session()->get('cart');

        // Add or update product in cart
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += 1;

            // Ensure image key exists even for previously added items
            if (!isset($cart[$productId]['image'])) {
                $cart[$productId]['image'] = $product->image_url ?? '/images/product-placeholder.jpg';
            }
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'store_id' => $product->store_id,
                'image' => $product->image_url ?? '/images/product-placeholder.jpg',
                'category' => $product->category ? $product->category->name : ''
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart');
    }
    /**
     * View cart contents
     */
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        return view('store.cart', compact('cart'));
    }

    /**
     * Checkout and create order
     */
    public function checkout(Request $request)
    {
        // Validate user authentication
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to complete your purchase');
        }

        // Retrieve cart from session
        $cart = session()->get('cart', []);

        // Validate cart contents
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Your cart is empty');
        }

        // Organize cart items by store
        $ordersToCreate = [];

        foreach ($cart as $item) {
            $storeId = $item['store_id'];

            if (!isset($ordersToCreate[$storeId])) {
                $ordersToCreate[$storeId] = [
                    'user_id' => Auth::id(),
                    'store_id' => $storeId,
                    'total_price' => 0,
                    'status' => 'pending',
                    'items' => []
                ];
            }

            $itemTotal = $item['price'] * $item['quantity'];
            $ordersToCreate[$storeId]['total_price'] += $itemTotal;

            $ordersToCreate[$storeId]['items'][] = [
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ];
        }

        // Save orders and items
        foreach ($ordersToCreate as $orderData) {
            // Create order
            $order = new Order();
            $order->user_id = $orderData['user_id'];
            $order->store_id = $orderData['store_id'];
            $order->total_price = $orderData['total_price'];
            $order->status = $orderData['status'];
            $order->save();

            // Create order items
            foreach ($orderData['items'] as $item) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item['product_id'];
                $orderItem->quantity = $item['quantity'];
                $orderItem->price = $item['price'];
                $orderItem->save();
            }
        }

        // Clear the cart
        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Your orders have been placed successfully!');
    }


    /**
     * Update product quantity in cart
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|numeric',
            'quantity' => 'required|numeric|min:1'
        ]);

        $productId = $request->product_id;
        $quantity = $request->quantity;

        // Check if cart exists
        if (!session()->has('cart')) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ]);
        }

        $cart = session()->get('cart');

        // Check if product exists in cart
        if (!isset($cart[$productId])) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found in cart'
            ]);
        }

        // Update quantity
        $cart[$productId]['quantity'] = $quantity;

        session()->put('cart', $cart);

        // Calculate new subtotal for this item
        $subtotal = $cart[$productId]['price'] * $quantity;

        // Calculate new cart total
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully',
            'subtotal' => $subtotal,
            'cartTotal' => $cartTotal
        ]);
    }

    /**
     * Remove product from cart
     */
    public function removeFromCart($productId)
    {
        // Check if cart exists
        if (!session()->has('cart')) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        $cart = session()->get('cart');

        // Check if product exists in cart
        if (!isset($cart[$productId])) {
            return redirect()->back()->with('error', 'Product not found in cart');
        }

        // Remove product from cart
        unset($cart[$productId]);

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product removed from cart');
    }

    public function about($id)
    {
        $store = Store::findOrFail($id);
        return view('store.about', compact('store'));
    }
}
