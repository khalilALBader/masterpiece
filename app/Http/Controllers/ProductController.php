<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Models\Store;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:seller');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $seller = Auth::guard('seller')->user();
        $products = $seller->products;

        return view('seller.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $seller = Auth::guard('seller')->user();
        $stores = $seller->stores;

        return view('seller.products.create', compact('categories', 'stores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'store_id' => 'required|exists:stores,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $seller = Auth::guard('seller')->user();

        // Check store ownership
        $store = Store::find($request->store_id);
        if ($store->seller_id !== $seller->id) {
            return back()->with('error', 'You cannot add products to this store');
        }

        // Handle single image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            // Store just the path, not the full URL
            $imagePath = 'storage/' . $imagePath;
        }
        
        // Save product
        $product = new Product([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'store_id' => $request->store_id,
            'seller_id' => $seller->id,
            'image_url' => $imagePath,
        ]);
        
        $product->save();

        return redirect()->route('seller.products.index')
            ->with('status', 'Product created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $seller = Auth::guard('seller')->user();

        if ($product->seller_id !== $seller->id) {
            return redirect()->route('seller.products.index')
                ->with('error', 'You do not have permission to view this product');
        }

        return view('seller.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $seller = Auth::guard('seller')->user();

        // Check if the product belongs to this seller
        if ($product->seller_id !== $seller->id) {
            return redirect()->route('seller.products.index')
                ->with('error', 'You do not have permission to edit this product');
        }

        $categories = Category::all();
        $stores = $seller->stores;

        return view('seller.products.edit', compact('product', 'categories', 'stores'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $seller = Auth::guard('seller')->user();

        // Check if the product belongs to this seller
        if ($product->seller_id !== $seller->id) {
            return redirect()->route('seller.products.index')
                ->with('error', 'You do not have permission to update this product');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'store_id' => 'required|exists:stores,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Verify that the store belongs to this seller
        $store = Store::find($request->store_id);
        if ($store->seller_id !== $seller->id) {
            return back()->with('error', 'You cannot move products to this store');
        }

        // Update product data
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->category_id = $request->category_id;
        $product->store_id = $request->store_id;

        // Handle image upload if a new file is provided
        if ($request->hasFile('image')) {
            $filePath = $request->file('image')->store('products', 'public');
            $product->image_url = 'storage/' . $filePath;
        }

        $product->save();

        return redirect()->route('seller.products.show', $product->id)
            ->with('status', 'Product updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $seller = Auth::guard('seller')->user();

        // Check if the product belongs to this seller
        if ($product->seller_id !== $seller->id) {
            return redirect()->route('seller.products.index')
                ->with('error', 'You do not have permission to delete this product');
        }

        // Delete the product
        $product->delete();

        return redirect()->route('seller.products.index')
            ->with('status', 'Product deleted successfully');
    }
}