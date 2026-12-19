<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan',
                'slug' => 'makanan',
                'description' => 'Hidangan hangat untuk menemani waktu makan.',
            ],
            [
                'name' => 'Minuman',
                'slug' => 'minuman',
                'description' => 'Kopi dan minuman segar pilihan Kedai Siiteng.',
            ],
            [
                'name' => 'Cemilan',
                'slug' => 'dessert',
                'description' => 'Pilihan manis untuk melengkapi momen.',
            ],
        ];

        foreach ($categories as $category) {
            Category::withTrashed()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    ...$category,
                    'is_active' => true,
                    'deleted_at' => null,
                ]
            );
        }

        $products = [
            [
                'category_slug' => 'makanan',
                'name' => 'Nasi Goreng Iteng',
                'slug' => 'nasi-goreng-iteng',
                'description' => 'Nasi goreng khas dengan ayam, telur, dan bumbu rumah.',
                'price' => 32000,
                'photo' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=900&q=85',
                'is_featured' => true,
            ],
            [
                'category_slug' => 'minuman',
                'name' => 'Kopi Susu Iteng',
                'slug' => 'kopi-susu-iteng',
                'description' => 'Espresso, susu creamy, dan gula aren dengan rasa seimbang.',
                'price' => 22000,
                'photo' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=85',
                'is_featured' => true,
            ],
            [
                'category_slug' => 'dessert',
                'name' => 'Tiramisu Classic',
                'slug' => 'tiramisu-classic',
                'description' => 'Mascarpone lembut dengan espresso aromatic.',
                'price' => 32000,
                'photo' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=900&q=85',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            $category = Category::withTrashed()->where('slug', $product['category_slug'])->firstOrFail();

            Product::withTrashed()->updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'photo' => $product['photo'],
                    'is_available' => true,
                    'is_featured' => $product['is_featured'],
                    'deleted_at' => null,
                ]
            );
        }
    }
}
