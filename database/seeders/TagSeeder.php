<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tag::create([
            'name' => 'Proxy',
            'slug' => 'proxy',
        ]);

        Tag::create([
            'name' => 'Price',
            'slug' => 'price',
        ]);

        Tag::create([
            'name' => 'Provider',
            'slug' => 'provider',
        ]);

        Tag::create([
            'name' => 'news',
            'slug' => 'news',
        ]);
    }
}
