<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate existing data
        DB::table('roles')->truncate();
        DB::table('users')->truncate();
        DB::table('categories')->truncate();
        DB::table('products')->truncate();
        
        // Create roles
        $adminRole = Role::create([
            'name' => 'Administrator',
            'slug' => 'admin',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        $userRole = Role::create([
            'name' => 'User',
            'slug' => 'user',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@shopease.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'phone' => '1234567890',
            'address' => '123 Admin Street, City, Country',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create regular users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'role_id' => $userRole->id,
                'phone' => '9876543210',
                'address' => '456 User Street, City, Country'
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
                'role_id' => $userRole->id,
                'phone' => '9876543211',
                'address' => '789 User Avenue, City, Country'
            ],
            [
                'name' => 'Test User',
                'email' => 'user@shopease.com',
                'password' => Hash::make('password'),
                'role_id' => $userRole->id,
                'phone' => '0987654321',
                'address' => 'User Address, City, Country'
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // Create categories
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Electronic items, gadgets, and accessories',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Clothing',
                'slug' => 'clothing',
                'description' => 'Fashion, apparel, and clothing items',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Books',
                'slug' => 'books',
                'description' => 'Books, magazines, and publications',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Home & Garden',
                'slug' => 'home-garden',
                'description' => 'Home decor, furniture, and garden items',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Sports',
                'slug' => 'sports',
                'description' => 'Sports equipment and accessories',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Toys',
                'slug' => 'toys',
                'description' => 'Toys and games for all ages',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create products
        $products = [
            // Electronics
            [
                'name' => 'iPhone 14 Pro',
                'slug' => 'iphone-14-pro',
                'description' => 'Latest iPhone with A16 Bionic chip, 48MP camera, and Dynamic Island',
                'price' => 129999,
                'compare_price' => 139999,
                'stock_quantity' => 25,
                'sku' => 'IP14PRO001',
                'category_id' => 1,
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.8,
                'reviews_count' => 150,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Samsung Galaxy S23 Ultra',
                'slug' => 'samsung-galaxy-s23-ultra',
                'description' => 'Premium Android phone with 200MP camera and S Pen',
                'price' => 119999,
                'compare_price' => 129999,
                'stock_quantity' => 30,
                'sku' => 'SGS23U001',
                'category_id' => 1,
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.7,
                'reviews_count' => 120,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'MacBook Pro 16"',
                'slug' => 'macbook-pro-16',
                'description' => 'Powerful laptop with M2 Pro chip, 16GB RAM, 512GB SSD',
                'price' => 199999,
                'compare_price' => 219999,
                'stock_quantity' => 15,
                'sku' => 'MBP16M2',
                'category_id' => 1,
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.9,
                'reviews_count' => 95,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Sony WH-1000XM5 Headphones',
                'slug' => 'sony-wh1000xm5',
                'description' => 'Industry-leading noise cancellation headphones',
                'price' => 29999,
                'compare_price' => 34999,
                'stock_quantity' => 50,
                'sku' => 'SONYXM5001',
                'category_id' => 1,
                'is_featured' => false,
                'is_active' => true,
                'rating' => 4.8,
                'reviews_count' => 200,
                'created_at' => now(),
                'updated_at' => now()
            ],
            
            // Clothing
            [
                'name' => 'Men\'s Cotton T-Shirt',
                'slug' => 'mens-cotton-tshirt',
                'description' => 'Comfortable 100% cotton t-shirt, available in multiple colors',
                'price' => 999,
                'compare_price' => 1499,
                'stock_quantity' => 200,
                'sku' => 'MCT001',
                'category_id' => 2,
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.5,
                'reviews_count' => 350,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Women\'s Denim Jeans',
                'slug' => 'womens-denim-jeans',
                'description' => 'Stylish denim jeans with perfect fit',
                'price' => 2499,
                'compare_price' => 3999,
                'stock_quantity' => 150,
                'sku' => 'WDJ001',
                'category_id' => 2,
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.6,
                'reviews_count' => 280,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Winter Jacket',
                'slug' => 'winter-jacket',
                'description' => 'Warm and comfortable winter jacket for cold weather',
                'price' => 4999,
                'compare_price' => 6999,
                'stock_quantity' => 80,
                'sku' => 'WJ001',
                'category_id' => 2,
                'is_featured' => false,
                'is_active' => true,
                'rating' => 4.7,
                'reviews_count' => 120,
                'created_at' => now(),
                'updated_at' => now()
            ],
            
            // Books
            [
                'name' => 'The Great Gatsby',
                'slug' => 'the-great-gatsby',
                'description' => 'Classic novel by F. Scott Fitzgerald',
                'price' => 399,
                'stock_quantity' => 300,
                'sku' => 'BOOK001',
                'category_id' => 3,
                'is_featured' => false,
                'is_active' => true,
                'rating' => 4.5,
                'reviews_count' => 500,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Learning Laravel',
                'slug' => 'learning-laravel',
                'description' => 'Complete guide to Laravel PHP framework',
                'price' => 1299,
                'compare_price' => 1999,
                'stock_quantity' => 100,
                'sku' => 'BOOK002',
                'category_id' => 3,
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.9,
                'reviews_count' => 75,
                'created_at' => now(),
                'updated_at' => now()
            ],
            
            // Home & Garden
            [
                'name' => 'Garden Tool Set',
                'slug' => 'garden-tool-set',
                'description' => 'Complete garden tool set with 10 pieces',
                'price' => 1999,
                'compare_price' => 2999,
                'stock_quantity' => 60,
                'sku' => 'HG001',
                'category_id' => 4,
                'is_featured' => false,
                'is_active' => true,
                'rating' => 4.4,
                'reviews_count' => 85,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Decorative Plant Pot',
                'slug' => 'decorative-plant-pot',
                'description' => 'Beautiful ceramic plant pot for home decor',
                'price' => 799,
                'stock_quantity' => 150,
                'sku' => 'HG002',
                'category_id' => 4,
                'is_featured' => false,
                'is_active' => true,
                'rating' => 4.3,
                'reviews_count' => 110,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Login: admin@shopease.com / password');
        $this->command->info('User Login: user@shopease.com / password');
    }
}