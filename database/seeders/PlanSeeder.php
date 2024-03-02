<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // STARTUNA SET
         DB::table('plans')->insert([
            'name_ru' => 'STARTUNA',
            'name_en' => 'STARTUNA',
            'price_traffic' => 5.00,
            'traffic' => 1,
            'port' => 1000,
            'price_month' => 5.00,
            'type' => 'dinamic',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // NEBULA SET
        DB::table('plans')->insert([
            'name_ru' => 'NEBULA SET',
            'name_en' => 'NEBULA SET',
            'price_traffic' => 3.00,
            'traffic' => 10,
            'port' => 1000,
            'price_month' => 30.00,
            'type' => 'dinamic',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // PROTOSTAR SET
        DB::table('plans')->insert([
            'name_ru' => 'PROTOSTAR SET',
            'name_en' => 'PROTOSTAR SET',
            'price_traffic' => 2.60,
            'traffic' => 30,
            'port' => 1000,
            'price_month' => 78.00,
            'type' => 'dinamic',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // SUPERNOVA SET
        DB::table('plans')->insert([
            'name_ru' => 'SUPERNOVA SET',
            'name_en' => 'SUPERNOVA SET',
            'price_traffic' => 160.00,
            'traffic' => 80,
            'port' => 1000,
            'price_month' => 160.00,
            'type' => 'dinamic',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // PULSAR SET
        DB::table('plans')->insert([
            'name_ru' => 'PULSAR SET',
            'name_en' => 'PULSAR SET',
            'price_traffic' => 1.70,
            'traffic' => 160,
            'port' => 1000,
            'price_month' => 272.00,
            'type' => 'dinamic',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        /** 
         * Static proxy
         */

        // STARTUNA SET
        DB::table('plans')->insert([
            'name_ru' => 'STARTUNA',
            'name_en' => 'STARTUNA',
            'price_traffic' => 5.00,
            'traffic' => 1,
            'port' => 1000,
            'price_month' => 5.00,
            'type' => 'static',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // NEBULA SET
        DB::table('plans')->insert([
            'name_ru' => 'NEBULA SET',
            'name_en' => 'NEBULA SET',
            'price_traffic' => 3.00,
            'traffic' => 10,
            'port' => 1000,
            'price_month' => 30.00,
            'type' => 'static',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // PROTOSTAR SET
        DB::table('plans')->insert([
            'name_ru' => 'PROTOSTAR SET',
            'name_en' => 'PROTOSTAR SET',
            'price_traffic' => 2.60,
            'traffic' => 30,
            'port' => 1000,
            'price_month' => 78.00,
            'type' => 'static',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // SUPERNOVA SET
        DB::table('plans')->insert([
            'name_ru' => 'SUPERNOVA SET',
            'name_en' => 'SUPERNOVA SET',
            'price_traffic' => 160.00,
            'traffic' => 80,
            'port' => 1000,
            'price_month' => 160.00,
            'type' => 'static',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // PULSAR SET
        DB::table('plans')->insert([
            'name_ru' => 'PULSAR SET',
            'name_en' => 'PULSAR SET',
            'price_traffic' => 1.70,
            'traffic' => 160,
            'port' => 1000,
            'price_month' => 272.00,
            'type' => 'static',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
