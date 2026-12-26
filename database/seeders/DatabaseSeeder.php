<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'finance', 'viewer'] as $role) {
            User::updateOrCreate(
                ['email' => "$role@example.com"],
                ['name' => ucfirst($role), 'password' => 'password', 'role' => $role]
            );
        }

        $salary = Category::firstOrCreate(['name' => 'Gaji', 'type' => 'income']);
        $food = Category::firstOrCreate(['name' => 'Makan', 'type' => 'expense']);

        $finance = User::where('email', 'finance@example.com')->first();

        if (Transaction::count() === 0) {
            Transaction::create([
                'user_id' => $finance->id,
                'category_id' => $salary->id,
                'amount' => 5000000,
                'transaction_date' => now(),
                'description' => 'Gaji bulanan',
            ]);

            Transaction::create([
                'user_id' => $finance->id,
                'category_id' => $food->id,
                'amount' => 50000,
                'transaction_date' => now(),
                'description' => 'Makan siang',
            ]);
        }
    }
}