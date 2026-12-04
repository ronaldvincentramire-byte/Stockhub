<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    
    private function onlyExisting(string $table, array $data): array
    {
        if (!Schema::hasTable($table)) {
            return [];
        }
        $columns = Schema::getColumnListing($table);
        return array_filter($data, fn($key) => in_array($key, $columns), ARRAY_FILTER_USE_KEY);
    }

    private function seedRow(string $table, array $unique, array $data): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }
        $filtered = $this->onlyExisting($table, $data);
        $filteredUnique = $this->onlyExisting($table, $unique);

        // Kung walang unique na column na meron, insert na lang
        if (empty($filteredUnique)) {
            DB::table($table)->insert(array_merge($filtered, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
            return;
        }

        DB::table($table)->updateOrInsert($filteredUnique, array_merge($filtered, [
            'created_at' => now(),
            'updated_at' => now(),
        ]));
    }

    public function run(): void
    {
        // 1. ADMIN USER
        $adminId = null;
        if (Schema::hasTable('users')) {
            $adminId = DB::table('users')->where('email', 'admin@stockhub.com')->value('id');
            if (!$adminId) {
                $adminId = DB::table('users')->insertGetId($this->onlyExisting('users', [
                    'name' => 'Ronald Vincent Ramirez',
                    'email' => 'admin@stockhub.com',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
           
            if (!$adminId) {
                $adminId = DB::table('users')->value('id') ?? 1;
            }
        } else {
            $adminId = 1;
        }

        // 2. CATEGORIES - 4
        $cats = [
            ['School Supplies', 'Notebooks, pens, and school items'],
            ['Snacks & Drinks', 'Food and drinks for students'],
            ['Cleaning', 'Cleaning and hygiene products'],
            ['Office Supplies', 'Office and printer supplies'],
        ];
        foreach ($cats as [$name, $desc]) {
            $this->seedRow('categories', ['name' => $name], [
                'name' => $name,
                'description' => $desc,
                'user_id' => $adminId,
            ]);
        }
        $catIds = Schema::hasTable('categories')
            ? DB::table('categories')->pluck('id', 'name')
            : collect();

        
        $students = [
            ['Ronald Vincent Ramirez', 'ronaldvincentramire@gmail.com', 'BSIS', '3rd Year'],
            ['Maria Santos', 'maria.santos@gmail.com', 'BSIS', '2nd Year'],
            ['Jose Reyes', 'jose.reyes@gmail.com', 'BSIT', '3rd Year'],
            ['Ana Lopez', 'ana.lopez@gmail.com', 'BSCS', '1st Year'],
            ['Pedro Cruz', 'pedro.cruz@gmail.com', 'BSIS', '4th Year'],
        ];
        foreach ($students as [$name, $email, $course, $year]) {
            $this->seedRow('students', ['email' => $email], [
                'name' => $name,
                'email' => $email,
                'course' => $course,
                'program' => $course,      
                'year' => $year,           
                'year_level' => $year,     
                'user_id' => $adminId,
            ]);
        }

       
        $products = [
            ['Ballpen Black', 'School Supplies', 'SCH-002', 15.00, 202, 'Black ballpen, smooth writing, 0.7mm'],
            ['Notebook 100 pages', 'School Supplies', 'SCH-003', 45.00, 100, 'Notebook 100 pages, ruled, for class notes'],
            ['Potato Chips', 'Snacks & Drinks', 'SNK-001', 25.00, 50, 'Potato chips, crispy snack, 60g'],
            ['Chocolate Bar', 'Snacks & Drinks', 'SNK-002', 20.00, 1, 'Chocolate bar, sweet snack, 50g'],
            ['Alcohol 500ml', 'Cleaning', 'CLN-001', 95.00, 3, 'Alcohol 500ml, 70% isopropyl, for disinfection'],
            ['Mineral Water 500ml', 'Snacks & Drinks', 'SNK-003', 15.00, 80, 'Mineral water 500ml, drinking water'],
        ];
        foreach ($products as [$name, $cat, $sku, $price, $qty, $desc]) {
            $this->seedRow('products', ['sku' => $sku], [
                'name' => $name,
                'category_id' => $catIds[$cat] ?? 1,
                'category' => $cat,
                'sku' => $sku,
                'price' => $price,
                'quantity' => $qty,
                'stock' => $qty,           
                'description' => $desc,
                'user_id' => $adminId,
            ]);
        }

        
        if (Schema::hasTable('stock_movements') && Schema::hasTable('products')) {
            // Burahin muna yung luma na walang notes para malinis
            if (Schema::hasColumn('stock_movements', 'notes')) {
                DB::table('stock_movements')->whereNull('notes')->delete();
            }

            $prods = DB::table('products')->pluck('id', 'name');
            $moves = [
                ['Ballpen Black', 'IN', 2, 'Restocked from supplier - Dec 4'],
                ['Alcohol 500ml', 'OUT', 1, 'Used for classroom cleaning'],
                ['Alcohol 500ml', 'IN', 10, 'Restocked from supplier - Dec 4'],
                ['Potato Chips', 'OUT', 5, 'Sold to students - Dec 4'],
                ['Ballpen Black', 'OUT', 3, 'Used for school activity'],
            ];
            foreach ($moves as [$pName, $type, $qty, $notes]) {
                if (!isset($prods[$pName])) continue;
                $data = $this->onlyExisting('stock_movements', [
                    'product_id' => $prods[$pName],
                    'type' => $type,
                    'quantity' => $qty,
                    'qty' => $qty,
                    'notes' => $notes,
                    'remarks' => $notes,
                    'user_id' => $adminId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                if (!empty($data)) {
                    DB::table('stock_movements')->insert($data);
                }
            }
        }
    }
}