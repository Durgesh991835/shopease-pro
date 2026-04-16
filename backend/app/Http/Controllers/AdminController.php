<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Admin Dashboard Stats
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total');
        
        // Order statistics by status
        $orderStats = [
            'pending' => Order::where('status', 'pending')->count(),
            'paid' => Order::where('status', 'paid')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count()
        ];
        
        // Monthly revenue for last 6 months
        $monthlyRevenue = Order::where('status', 'delivered')
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get()
            ->map(function ($item) {
                $item->month_name = date('F', mktime(0, 0, 0, $item->month, 1));
                return $item;
            });
        
        // Recent orders
        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();
        
        // Top selling products
        $topProducts = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_users' => $totalUsers,
                'total_orders' => $totalOrders,
                'total_products' => $totalProducts,
                'total_revenue' => $totalRevenue,
                'order_stats' => $orderStats,
                'monthly_revenue' => $monthlyRevenue,
                'recent_orders' => $recentOrders,
                'top_products' => $topProducts
            ]
        ]);
    }
    
    // Add this method to app/Http/Controllers/AdminController.php

public function getRoles()
{
    $roles = \App\Models\Role::all();
    return response()->json([
        'success' => true,
        'data' => $roles
    ]);
}
    /**
     * Get all categories
     */
   public function getCategories()
{
    $categories = Category::where('is_active', true)->get();
    return response()->json([
        'success' => true,
        'data' => $categories
    ]);
}
    
    /**
     * Create category
     */
    public function storeCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $data = $request->except('image');
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = true;
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $data['image'] = $path;
        }
        
        $category = Category::create($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }
    
    /**
     * Update category
     */
    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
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
        }
        
        if ($request->hasFile('image')) {
            if ($category->image) {
                \Storage::disk('public')->delete($category->image);
            }
            $path = $request->file('image')->store('categories', 'public');
            $data['image'] = $path;
        }
        
        $category->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'data' => $category
        ]);
    }
    
    /**
     * Delete category
     */
    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        
        // Check if category has products
        if ($category->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'error' => 'Cannot delete category with associated products'
            ], 400);
        }
        
        if ($category->image) {
            \Storage::disk('public')->delete($category->image);
        }
        
        $category->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
    
    /**
     * Get all orders (Admin)
     */
    public function getAllOrders(Request $request)
    {
        $query = Order::with('user');
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Search by order number
        if ($request->has('search') && $request->search) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }
        
        $orders = $query->latest()->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }
    
    /**
     * Get all users (Admin)
     */
    public function getUsers()
    {
        $users = User::with('role')->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }
    
    /**
     * Update user role (Admin)
     */
    public function updateUserRole(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'role_id' => 'required|exists:roles,id'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $user = User::findOrFail($id);
        $user->update(['role_id' => $request->role_id]);
        
        return response()->json([
            'success' => true,
            'message' => 'User role updated successfully',
            'data' => $user->load('role')
        ]);
    }
    
    /**
     * Delete user (Admin)
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'error' => 'Cannot delete your own account'
            ], 400);
        }
        
        $user->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }
    
    /**
     * Get user wishlist
     */
    public function getWishlist()
    {
        $wishlist = auth()->user()->wishlist()->with('category')->get();
        
        return response()->json([
            'success' => true,
            'data' => $wishlist
        ]);
    }
    
    /**
     * Add to wishlist
     */
    public function addToWishlist($productId)
    {
        $product = Product::findOrFail($productId);
        
        auth()->user()->wishlist()->syncWithoutDetaching([$productId]);
        
        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist'
        ]);
    }
    
    /**
     * Remove from wishlist
     */
    public function removeFromWishlist($productId)
    {
        auth()->user()->wishlist()->detach($productId);
        
        return response()->json([
            'success' => true,
            'message' => 'Product removed from wishlist'
        ]);
    }
    
    /**
     * Add product review
     */
    public function addReview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Check if user already reviewed this product
        $existingReview = Review::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();
        
        if ($existingReview) {
            return response()->json([
                'success' => false,
                'error' => 'You have already reviewed this product'
            ], 400);
        }
        
        $review = Review::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => true // Auto-approve for now, can be changed to admin approval
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully',
            'data' => $review->load('user')
        ], 201);
    }
    
    /**
     * Get product reviews
     */
    public function getProductReviews($productId)
    {
        $reviews = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->with('user')
            ->latest()
            ->paginate(10);
        
        return response()->json([
            'success' => true,
            'data' => $reviews
        ]);
    }
    
    /**
     * Get products by category
     */
    public function getCategoryProducts($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        $products = $category->products()
            ->where('is_active', true)
            ->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => [
                'category' => $category,
                'products' => $products
            ]
        ]);
    }
}