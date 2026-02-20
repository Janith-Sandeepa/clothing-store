<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Women', 'slug' => 'women'],
            ['name' => 'Men',   'slug' => 'men'],
            ['name' => 'Kids',  'slug' => 'kids'],
            ['name' => 'Sale',  'slug' => 'sale'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }
    }
}
