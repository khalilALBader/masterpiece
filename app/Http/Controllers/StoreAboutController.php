<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StoreAboutController extends Controller
{
    /**
     * Show the form for editing the store's about page.
     */
    public function edit()
    {
        $seller = Auth::guard('seller')->user();
        $store = $seller->stores->first();
        
        if (!$store) {
            return redirect()->route('seller.stores.create')
                ->with('error', 'You need to create a store first.');
        }
        
        return view('seller.stores.about.edit', compact('store'));
    }
    
    /**
     * Update the store's about page information.
     */
    public function update(Request $request)
    {
        $seller = Auth::guard('seller')->user();
        $store = $seller->stores->first();
        
        if (!$store) {
            return redirect()->route('seller.stores.create')
                ->with('error', 'You need to create a store first.');
        }
        
        $request->validate([
            'about_content' => 'nullable|string',
            'mission_statement' => 'nullable|string',
            'about_banner_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone' => 'nullable|string|max:10',
            'email' => 'nullable|string|max:255',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'whatsapp' => 'nullable|string|max:10',
        ]);
        
        // Handle banner image upload
        if ($request->hasFile('about_banner_img')) {
            // Delete old image if it exists
            if ($store->about_banner_img) {
                Storage::delete('public/store_banners/' . basename($store->about_banner_img));
            }
            
            $imagePath = $request->file('about_banner_img')->store('store_banners', 'public');
            $imageUrl = Storage::url($imagePath);
            $store->about_banner_img = $imageUrl;
        }
        
        // Update about page content
        $store->about_content = $request->about_content;
        $store->mission_statement = $request->mission_statement;
        
        // Update social media links
        $store->phone = $request->phone;
        $store->email = $request->email;
        $store->facebook = $request->facebook;
        $store->instagram = $request->instagram;
        $store->whatsapp = $request->whatsapp;
        
        $store->save();
        
        return redirect()->route('seller.stores.about.edit')
            ->with('success', 'About page updated successfully');
    }
    
    /**
     * Display the store's about page (for preview).
     */
    public function preview()
    {
        $seller = Auth::guard('seller')->user();
        $store = $seller->stores->first();
        
        if (!$store) {
            return redirect()->route('seller.stores.create')
                ->with('error', 'You need to create a store first.');
        }
        
        return view('seller.stores.about.preview', compact('store'));
    }

    
}