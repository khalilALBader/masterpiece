<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    /**
     * Display a listing of stores for the authenticated seller.
     */
    public function index()
    {
        try {
            $seller = Auth::guard('seller')->user();
            
            // Check if seller exists
            if (!$seller) {
                return redirect()->route('seller.login')->with('error', 'Please login first.');
            }
            
            // Get stores with proper error handling
            $stores = Store::where('seller_id', $seller->id)->get();

            return view('seller.stores.index', compact('stores'));
            
        } catch (\Exception $e) {
            // Fallback: return empty collection
            $stores = collect([]);
            return view('seller.stores.index', compact('stores'));
        }
    }

    /**
     * Show the form for creating a new store.
     */
    public function create()
    {
        $seller = Auth::guard('seller')->user();

        // Check if seller already has a store
        if ($seller->stores->count() > 0) {
            return redirect()->route('seller.stores.index')
                ->with('error', 'You can only create one store. Please manage your existing store.');
        }

        return view('seller.stores.create');
    }

    /**
     * Store a newly created store in storage.
     */
    public function store(Request $request)
    {
        $seller = Auth::guard('seller')->user();

        // Check if seller already has a store
        if ($seller->stores->count() > 0) {
            return redirect()->route('seller.stores.index')
                ->with('error', 'You can only create one store. Please manage your existing store.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
        ]);

        $store = new Store([
            'name' => $request->name,
            'description' => $request->description,
            'phone' => $request->phone,
            'email' => $request->email,
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'seller_id' => $seller->id,
            'is_approved' => 0, // Default to not approved
        ]);

        // Handle logo upload if a file is provided
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filePath = $file->store('stores/logos', 'public');
            $store->logo_url = Storage::url($filePath);
        }

        $store->save();

        return redirect()->route('seller.stores.index')
            ->with('success', 'Store created successfully and is pending approval');
    }

    /**
     * Display the specified store (only if approved).
     */
    public function show(Store $store)
    {
        // Check if the store belongs to the authenticated seller
        $this->authorizeStore($store);

        // Check if store is approved
        if ($store->is_approved != 1) {
            return redirect()->route('seller.stores.index')
                ->with('error', 'Store is not approved yet and cannot be displayed publicly.');
        }

        return view('seller.stores.show', compact('store'));
    }

    /**
     * Show the form for editing the specified store.
     */
    public function edit(Store $store)
    {
        // Check if the store belongs to the authenticated seller
        $this->authorizeStore($store);

        return view('seller.stores.edit', compact('store'));
    }

    /**
     * Update the specified store in storage.
     */
    public function update(Request $request, Store $store)
    {
        try {
            // Check if the store belongs to the authenticated seller
            $this->authorizeStore($store);

            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'facebook' => 'nullable|url|max:255',
                'instagram' => 'nullable|url|max:255',
            ]);

            $updateData = [
                'name' => $request->name,
                'description' => $request->description,
                'phone' => $request->phone ?? null,
                'email' => $request->email ?? null,
                'facebook' => $request->facebook ?? null,
                'instagram' => $request->instagram ?? null,
            ];

            // Handle logo upload
            if ($request->hasFile('logo')) {
                // Delete old logo if it exists
                if ($store->logo_url) {
                    $oldPath = str_replace('/storage/', 'public/', $store->logo_url);
                    if (Storage::exists($oldPath)) {
                        Storage::delete($oldPath);
                    }
                }

                $filePath = $request->file('logo')->store('stores/logos', 'public');
                $updateData['logo_url'] = Storage::url($filePath);
            }

            // Update the store
            $store->update($updateData);

            return redirect()->route('seller.stores.index')
                ->with('success', 'Store information updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update store. Please try again.');
        }
    }

    /**
     * Remove the specified store from storage.
     */
    public function destroy(Store $store)
    {
        // Check if the store belongs to the authenticated seller
        $this->authorizeStore($store);

        // Check if store has products
        if ($store->products->count() > 0) {
            return redirect()->route('seller.stores.index')
                ->with('error', 'Cannot delete store with products. Remove all products first.');
        }

        // Delete store logo if it exists
        if ($store->logo_url) {
            $logoPath = str_replace('/storage/', 'public/', $store->logo_url);
            if (Storage::exists($logoPath)) {
                Storage::delete($logoPath);
            }
        }

        // Delete store banner if it exists
        if ($store->about_banner_img) {
            $bannerPath = str_replace('/storage/', 'public/', $store->about_banner_img);
            if (Storage::exists($bannerPath)) {
                Storage::delete($bannerPath);
            }
        }

        $store->delete();

        return redirect()->route('seller.stores.index')
            ->with('success', 'Store deleted successfully');
    }

    /**
     * Display approved stores publicly (for customer view).
     */
    public function publicIndex()
    {
        $stores = Store::where('is_approved', 1)->get();
        
        return view('public.stores.index', compact('stores'));
    }

    /**
     * Display a specific approved store publicly (for customer view).
     */
    public function publicShow(Store $store)
    {
        // Check if store is approved
        if ($store->is_approved != 1) {
            abort(404, 'Store not found or not available.');
        }

        return view('public.stores.show', compact('store'));
    }

    /**
     * Ensure the authenticated seller owns the store.
     */
    private function authorizeStore(Store $store)
    {
        $seller = Auth::guard('seller')->user();

        if ($store->seller_id !== $seller->id) {
            abort(403, 'Unauthorized action.');
        }
    }
}