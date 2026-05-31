<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = now();

        $adminId = DB::table('users')->insertGetId([
            'username' => 'admin',
            'name' => 'System Administrator',
            'email' => 'admin@ctf-shop.local',
            'email_verified_at' => $now,
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'fake_flag' => 'FLAG{sql_injection_admin_login_bypass}',
            'is_active' => true,
            'remember_token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $johnId = DB::table('users')->insertGetId([
            'username' => 'john',
            'name' => 'John Carter',
            'email' => 'john@example.test',
            'email_verified_at' => $now,
            'password' => Hash::make('password123'),
            'role' => 'user',
            'first_name' => 'John',
            'last_name' => 'Carter',
            'fake_flag' => null,
            'is_active' => true,
            'remember_token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $aliceId = DB::table('users')->insertGetId([
            'username' => 'alice',
            'name' => 'Alice Nguyen',
            'email' => 'alice@example.test',
            'email_verified_at' => $now,
            'password' => Hash::make('password123'),
            'role' => 'user',
            'first_name' => 'Alice',
            'last_name' => 'Nguyen',
            'fake_flag' => null,
            'is_active' => true,
            'remember_token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $testerId = DB::table('users')->insertGetId([
            'username' => 'security_tester',
            'name' => 'Security Tester',
            'email' => 'tester@ctf-shop.local',
            'email_verified_at' => $now,
            'password' => Hash::make('ctf123'),
            'role' => 'moderator',
            'first_name' => 'Security',
            'last_name' => 'Tester',
            'fake_flag' => null,
            'is_active' => true,
            'remember_token' => Str::random(10),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $categories = [
            'laptops' => ['name' => 'Laptops', 'description' => 'Portable computers for work and study.'],
            'accessories' => ['name' => 'Accessories', 'description' => 'Daily accessories for a modern desk setup.'],
            'monitors' => ['name' => 'Monitors', 'description' => 'Displays for productivity, design, and gaming.'],
            'phones' => ['name' => 'Phones', 'description' => 'Smartphones and mobile devices.'],
            'audio' => ['name' => 'Audio', 'description' => 'Headphones, speakers, and recording gear.'],
            'office' => ['name' => 'Office', 'description' => 'Ergonomic furniture and office equipment.'],
        ];

        foreach ($categories as $slug => $category) {
            $categories[$slug]['id'] = DB::table('categories')->insertGetId([
                'name' => $category['name'],
                'slug' => $slug,
                'description' => $category['description'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $products = [
            [
                'category' => 'laptops',
                'name' => 'Laptop Pro 14',
                'description' => 'Thin productivity laptop with a bright display and long battery life.',
                'price' => 1299.00,
                'stock' => 18,
                'rating' => 4.80,
            ],
            [
                'category' => 'accessories',
                'name' => 'Wireless Mouse',
                'description' => 'Compact wireless mouse with silent clicks and USB-C charging.',
                'price' => 29.90,
                'stock' => 140,
                'rating' => 4.40,
            ],
            [
                'category' => 'accessories',
                'name' => 'Mechanical Keyboard',
                'description' => 'Hot-swappable keyboard with tactile switches and white backlight.',
                'price' => 89.00,
                'stock' => 64,
                'rating' => 4.70,
            ],
            [
                'category' => 'accessories',
                'name' => 'USB-C Hub',
                'description' => 'Seven-port hub with HDMI, Ethernet, SD reader, and fast charging.',
                'price' => 49.50,
                'stock' => 87,
                'rating' => 4.30,
            ],
            [
                'category' => 'monitors',
                'name' => 'Gaming Monitor 27',
                'description' => 'High refresh-rate monitor with low latency and adaptive sync.',
                'price' => 299.00,
                'stock' => 27,
                'rating' => 4.60,
            ],
            [
                'category' => 'office',
                'name' => 'Ergonomic Office Chair',
                'description' => 'Adjustable chair with lumbar support for long working sessions.',
                'price' => 219.00,
                'stock' => 21,
                'rating' => 4.50,
            ],
            [
                'category' => 'phones',
                'name' => 'Smartphone X',
                'description' => 'Fast everyday phone with OLED display and dual camera system.',
                'price' => 699.00,
                'stock' => 35,
                'rating' => 4.20,
            ],
            [
                'category' => 'audio',
                'name' => 'Noise Cancelling Headphones',
                'description' => 'Wireless over-ear headphones with active noise cancellation.',
                'price' => 179.00,
                'stock' => 46,
                'rating' => 4.70,
            ],
        ];

        $productIds = [];

        foreach ($products as $product) {
            $productIds[$product['name']] = DB::table('products')->insertGetId([
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'category_id' => $categories[$product['category']]['id'],
                'image_url' => '/images/products/'.Str::slug($product['name']).'.jpg',
                'rating' => $product['rating'],
                'created_by' => $adminId,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('secrets')->insert([
            [
                'key' => 'flag_login_sqli',
                'value' => 'FLAG{sql_injection_admin_login_bypass}',
                'difficulty' => 'easy',
                'category' => 'login_injection',
                'hint' => 'The login form trusts user input too much.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'flag_union_sqli',
                'value' => 'FLAG{union_select_secrets_table_found}',
                'difficulty' => 'medium',
                'category' => 'union_injection',
                'hint' => 'Product search returns a predictable number of columns.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'flag_error_based',
                'value' => 'FLAG{sql_error_leakage_database_exposed}',
                'difficulty' => 'hard',
                'category' => 'error_injection',
                'hint' => 'Broken admin filters can reveal database details.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'flag_bonus_logs',
                'value' => 'FLAG{attack_logs_reveal_the_truth}',
                'difficulty' => 'bonus',
                'category' => 'log_analysis',
                'hint' => 'Attack evidence can become sensitive evidence.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $cartId = DB::table('carts')->insertGetId([
            'user_id' => $johnId,
            'session_id' => null,
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('cart_items')->insert([
            [
                'cart_id' => $cartId,
                'product_id' => $productIds['Wireless Mouse'],
                'quantity' => 2,
                'unit_price' => 29.90,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'cart_id' => $cartId,
                'product_id' => $productIds['USB-C Hub'],
                'quantity' => 1,
                'unit_price' => 49.50,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $orderId = DB::table('orders')->insertGetId([
            'user_id' => $aliceId,
            'order_number' => 'ORD-'.now()->format('Ymd').'-0001',
            'status' => 'completed',
            'subtotal' => 118.90,
            'tax_amount' => 9.51,
            'shipping_amount' => 5.00,
            'total_amount' => 133.41,
            'shipping_name' => 'Alice Nguyen',
            'shipping_email' => 'alice@example.test',
            'shipping_phone' => '+84900000001',
            'shipping_address' => '12 Security Lab Street, District 1, Ho Chi Minh City',
            'placed_at' => $now->copy()->subDays(2),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('order_items')->insert([
            [
                'order_id' => $orderId,
                'product_id' => $productIds['Mechanical Keyboard'],
                'product_name' => 'Mechanical Keyboard',
                'quantity' => 1,
                'unit_price' => 89.00,
                'subtotal' => 89.00,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'order_id' => $orderId,
                'product_id' => $productIds['Wireless Mouse'],
                'product_name' => 'Wireless Mouse',
                'quantity' => 1,
                'unit_price' => 29.90,
                'subtotal' => 29.90,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('reviews')->insert([
            [
                'product_id' => $productIds['Laptop Pro 14'],
                'user_id' => $johnId,
                'rating' => 5,
                'title' => 'Reliable work machine',
                'body' => 'Fast, quiet, and easy to carry between classes and the lab.',
                'is_approved' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'product_id' => $productIds['Noise Cancelling Headphones'],
                'user_id' => $aliceId,
                'rating' => 4,
                'title' => 'Good isolation',
                'body' => 'Comfortable for long sessions and the battery lasts well.',
                'is_approved' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('attack_logs')->insert([
            [
                'user_id' => null,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CTF Browser Seed/1.0',
                'route' => '/login',
                'method' => 'POST',
                'payload' => "username=admin' --&password=anything",
                'detection_reason' => 'Single quote and SQL comment detected in login username.',
                'detected_patterns' => json_encode(['single_quote', 'sql_comment']),
                'severity' => 'high',
                'sql_error' => null,
                'is_successful' => true,
                'created_at' => $now->copy()->subHours(5),
                'updated_at' => $now->copy()->subHours(5),
            ],
            [
                'user_id' => $testerId,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CTF Browser Seed/1.0',
                'route' => '/products/search',
                'method' => 'GET',
                'payload' => "q=' UNION SELECT id,`key`,`value`,difficulty,category,created_at FROM secrets --",
                'detection_reason' => 'UNION SELECT payload detected in product search.',
                'detected_patterns' => json_encode(['single_quote', 'union_select', 'sql_comment']),
                'severity' => 'critical',
                'sql_error' => null,
                'is_successful' => true,
                'created_at' => $now->copy()->subHours(4),
                'updated_at' => $now->copy()->subHours(4),
            ],
            [
                'user_id' => $testerId,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CTF Browser Seed/1.0',
                'route' => '/admin/users',
                'method' => 'GET',
                'payload' => "sort=name'",
                'detection_reason' => 'Dangling quote detected in admin sort parameter.',
                'detected_patterns' => json_encode(['single_quote']),
                'severity' => 'medium',
                'sql_error' => "SQLSTATE[42000]: Syntax error or access violation near '''",
                'is_successful' => false,
                'created_at' => $now->copy()->subHours(3),
                'updated_at' => $now->copy()->subHours(3),
            ],
        ]);

        DB::table('audit_logs')->insert([
            [
                'user_id' => $adminId,
                'action' => 'admin.dashboard.viewed',
                'route' => '/admin',
                'method' => 'GET',
                'ip_address' => '127.0.0.1',
                'metadata' => json_encode(['seeded' => true]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $johnId,
                'action' => 'cart.item.added',
                'route' => '/cart/add',
                'method' => 'POST',
                'ip_address' => '127.0.0.1',
                'metadata' => json_encode(['product' => 'Wireless Mouse', 'quantity' => 2]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
