<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Seller;
use App\Models\Store;
use App\Http\Requests\StoreAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Dashboard with statistics
        $totalSellers = Seller::count();
        $approvedSellers = Seller::where('is_approved', true)->count();
        $pendingSellers = Seller::where('is_approved', false)->count();
        $totalStores = Store::count();

        return view('admin.dashboard', compact(
            'totalSellers', 
            'approvedSellers', 
            'pendingSellers', 
            'totalStores'
        ));
    }

    /**
     * Display all sellers
     */
    public function sellers(Request $request)
    {
        $query = Seller::with(['stores' => function($q) {
            $q->select('id', 'seller_id', 'name');
        }]);

        // Filter by approval status
        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->status == 'pending') {
                $query->where('is_approved', false);
            }
        }

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        $sellers = $query->paginate(15);

        return view('admin.sellers.index', compact('sellers'));
    }

    /**
     * Show the form for creating a new seller.
     */
    public function createSeller()
    {
        return view('admin.sellers.create');
    }

    /**
     * Store a newly created seller in storage.
     */
    public function storeSeller(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:sellers'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'is_approved' => ['boolean']
        ]);

        $seller = Seller::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'is_approved' => $request->has('is_approved') ? true : false,
        ]);

        return redirect()->route('admin.sellers.index')
                        ->with('success', 'Seller created successfully.');
    }

    /**
     * Show specific seller details
     */
    public function showSeller(Seller $seller)
    {
        $seller->load(['stores', 'products.category']);

        // إحصائيات البائع
        $totalStores = $seller->stores->count();
        $totalProducts = $seller->products->count();
        $totalOrders = DB::table('orders')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.seller_id', $seller->id)
            ->distinct('orders.id')
            ->count();

        return view('admin.sellers.show', compact(
            'seller', 
            'totalStores', 
            'totalProducts', 
            'totalOrders'
        ));
    }

    /**
     * Show the form for editing the specified seller.
     */
    public function editSeller(Seller $seller)
    {
        return view('admin.sellers.edit', compact('seller'));
    }

    /**
     * Update the specified seller in storage.
     */
    public function updateSeller(Request $request, Seller $seller)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:sellers,email,' . $seller->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'is_approved' => ['boolean']
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'is_approved' => $request->has('is_approved') ? true : false,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $seller->update($updateData);

        return redirect()->route('admin.sellers.index')
                        ->with('success', 'Seller updated successfully.');
    }

    /**
     * Remove the specified seller from storage.
     */
    public function destroySeller(Seller $seller)
    {
        try {
            $seller->delete();
            return redirect()->route('admin.sellers.index')
                            ->with('success', 'Seller deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.sellers.index')
                            ->with('error', 'Cannot delete seller. Please remove associated stores and products first.');
        }
    }

    /**
     * Toggle seller approval status
     */
    public function toggleSellerStatus(Seller $seller)
    {
        $seller->is_approved = !$seller->is_approved;
        $seller->save();

        $status = $seller->is_approved ? 'approved' : 'rejected';
        
        return redirect()->back()->with('success', "Seller has been {$status} successfully.");
    }

    /**
     * Bulk actions for sellers
     */
    public function bulkSellerAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'seller_ids' => 'required|array',
            'seller_ids.*' => 'exists:sellers,id'
        ]);

        $action = $request->action;
        $sellerIds = $request->seller_ids;

        if ($action == 'approve') {
            Seller::whereIn('id', $sellerIds)->update(['is_approved' => true]);
            $message = 'Selected sellers have been approved successfully.';
        } else {
            Seller::whereIn('id', $sellerIds)->update(['is_approved' => false]);
            $message = 'Selected sellers have been rejected successfully.';
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Show all stores
     */
    public function stores(Request $request)
    {
        $query = Store::with(['seller' => function($q) {
            $q->select('id', 'name', 'email', 'is_approved');
        }]);

        // Filter by seller approval status
        if ($request->has('seller_status') && $request->seller_status != '') {
            if ($request->seller_status == 'approved') {
                $query->whereHas('seller', function($q) {
                    $q->where('is_approved', true);
                });
            } elseif ($request->seller_status == 'pending') {
                $query->whereHas('seller', function($q) {
                    $q->where('is_approved', false);
                });
            }
        }

        // Filter by seller
        if ($request->has('seller_id') && $request->seller_id != '') {
            $query->where('seller_id', $request->seller_id);
        }

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('seller', function($sq) use ($search) {
                      $sq->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $stores = $query->paginate(15);
        $sellers = Seller::where('is_approved', true)->get(['id', 'name']);

        return view('admin.stores.index', compact('stores', 'sellers'));
    }

    /**
     * Show specific store details
     */
    public function showStore(Store $store)
    {
        $store->load(['seller', 'products.category']);
        
        // Get store statistics
        $totalProducts = $store->products->count();
        $totalOrders = DB::table('orders')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.store_id', $store->id)
            ->distinct('orders.id')
            ->count();

        return view('admin.stores.show', compact(
            'store', 
            'totalProducts', 
            'totalOrders'
        ));
    }

    public function getRouteKeyName()
    {
        return 'id'; // الافتراضي، بس حطها لو حاب تكون صريح
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdminRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        //
    }
}