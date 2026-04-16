<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Get all products with filters
     */
    // app/Http/Controllers/ProductController.php
public function index(Request $request)
{
    $query = Product::with('category')->where('is_active', true);

    // Search by name
    if ($request->has('search') && $request->search) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter by category
    if ($request->has('category') && $request->category) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    // Filter by price range
    if ($request->has('min_price') && $request->min_price) {
        $query->where('price', '>=', $request->min_price);
    }
    if ($request->has('max_price') && $request->max_price) {
        $query->where('price', '<=', $request->max_price);
    }

    // Sort
    $sort = $request->get('sort', 'latest');
    switch ($sort) {
        case 'price_low':
            $query->orderBy('price', 'asc');
            break;
        case 'price_high':
            $query->orderBy('price', 'desc');
            break;
        case 'popular':
            $query->orderBy('reviews_count', 'desc');
            break;
        default:
            $query->latest();
    }

    $perPage = $request->get('per_page', 12);
    $products = $query->paginate($perPage);
    
    // Transform products to add image_url
    $products->getCollection()->transform(function ($product) {
        $product->image_url = $product->image ? asset('storage/' . $product->image) : null;
        $product->discount_percentage = $product->discount_percentage;
        return $product;
    });

    return response()->json([
        'success' => true,
        'data' => $products
    ]);
}
    /**
     * Get featured products
     */
    public function featured()
    {
        $products = Product::where('is_featured', true)
            ->where('is_active', true)
            ->with('category')
            ->take(8)
            ->get()
            ->map(function ($product) {
                $product->image_url = $product->image_url;
                return $product;
            });

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Get single product
     */
    public function show($id)
    {
        $product = Product::with(['category', 'reviews' => function($query) {
                $query->where('is_approved', true)->with('user');
            }])
            ->where('is_active', true)
            ->findOrFail($id);
        
        $product->image_url = $product->image_url;

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Store new product (Admin)
     */
 public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'description' => 'required',
        'price' => 'required|numeric|min:0',
        'compare_price' => 'nullable|numeric|min:0',
        'stock_quantity' => 'required|integer|min:0',
        'sku' => 'required|unique:products,sku',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'is_featured' => 'boolean',
        'is_active' => 'boolean'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $data = $request->except('image');
    
    // Fix: Generate slug properly
    $data['slug'] = Str::slug(trim($request->name));
    
    // Ensure unique slug
    $originalSlug = $data['slug'];
    $count = 1;
    while (Product::where('slug', $data['slug'])->exists()) {
        $data['slug'] = $originalSlug . '-' . $count++;
    }

    // Fix: Properly handle boolean fields
    $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
    $data['is_active'] = $request->has('is_active') ? 1 : 1;

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('products', 'public');
        $data['image'] = $path;
    }

    $product = Product::create($data);

    return response()->json([
        'success' => true,
        'message' => 'Product created successfully',
        'data' => $product
    ], 201);
}

    /**
     * Update product (Admin)
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'sometimes|integer|min:0',
            'sku' => 'sometimes|unique:products,sku,' . $product->id,
            'category_id' => 'sometimes|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('image');
        
        if ($request->has('name')) {
            $data['slug'] = Str::slug($request->name);
            // Ensure unique slug
            $count = 1;
            while (Product::where('slug', $data['slug'])->where('id', '!=', $product->id)->exists()) {
                $data['slug'] = Str::slug($request->name) . '-' . $count++;
            }
        }

        if ($request->has('is_featured')) {
            $data['is_featured'] = $request->is_featured;
        }
        
        if ($request->has('is_active')) {
            $data['is_active'] = $request->is_active;
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ]);
    }

    /**
     * Delete product (Admin)
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete product image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    }
}