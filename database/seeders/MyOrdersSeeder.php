<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MyOrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('my_orders')->insert([
            'user_id' => 3,
            'plan_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('my_orders')->insert([
            'user_id' => 3,
            'plan_id' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('my_orders')->insert([
            'user_id' => 3,
            'plan_id' => 4,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('my_orders')->insert([
            'user_id' => 4,
            'plan_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('my_orders')->insert([
            'user_id' => 4,
            'plan_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('my_orders')->insert([
            'user_id' => 4,
            'plan_id' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
