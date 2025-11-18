<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
// Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Create categories
        $electronics = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic devices and gadgets'
        ]);

        $clothing = Category::create([
            'name' => 'Clothing',
            'description' => 'Fashion and apparel'
        ]);

        $books = Category::create([
            'name' => 'Books',
            'description' => 'Books and literature'
        ]);

        // Create products
        Product::create([
            'name' => 'Wireless Headphones',
            'description' => 'Premium wireless headphones with noise cancellation',
            'price' => 199.99,
            'stock' => 50,
            'category_id' => $electronics->id,
            'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500'
        ]);

        Product::create([
            'name' => 'Smart Watch',
            'description' => 'Fitness tracking smartwatch with heart rate monitor',
            'price' => 299.99,
            'stock' => 30,
            'category_id' => $electronics->id,
            'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500'
        ]);

        Product::create([
            'name' => 'Cotton T-Shirt',
            'description' => 'Comfortable cotton t-shirt available in multiple colors',
            'price' => 29.99,
            'stock' => 100,
            'category_id' => $clothing->id,
            'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500'
        ]);

        Product::create([
            'name' => 'Denim Jeans',
            'description' => 'Classic fit denim jeans',
            'price' => 59.99,
            'stock' => 75,
            'category_id' => $clothing->id,
            'image_url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500'
        ]);

        Product::create([
            'name' => 'The Great Gatsby',
            'description' => 'Classic American novel by F. Scott Fitzgerald',
            'price' => 14.99,
            'stock' => 200,
            'category_id' => $books->id,
            'image_url' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=500'
        ]);
    }
}
