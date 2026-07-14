<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Oma Ankara Maxi Gown',
                'slug' => 'oma-ankara-maxi-gown',
                'description' => 'Make a grand entry in our Oma Ankara Maxi Gown. Designed with premium, vibrant 100% cotton Ankara wax print, this floor-length gown features a flattering cinched waist, pockets, and a dramatic statement sleeve. Perfect for weddings, formal gatherings, or elegant Sunday wear.',
                'price' => 24500.00,
                'sale_price' => 19900.00,
                'category' => 'ankara-gowns',
                'images' => ['images/products/oma_ankara_gown.png'],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL', 'Custom'],
                'is_featured' => true,
                'in_stock' => true,
            ],
            [
                'name' => 'Adire Two-Piece Set',
                'slug' => 'adire-two-piece-set',
                'description' => 'Step out in contemporary luxury with our hand-dyed Adire Two-Piece Set. Features a chic sleeveless crop top with an adjustable back tie and matching high-waisted wide-leg trousers. Comfortable, elegant, and perfect for resort wear or brunch with friends.',
                'price' => 28000.00,
                'sale_price' => null,
                'category' => 'two-pieces',
                'images' => ['images/products/adire_two_piece.png'],
                'sizes' => ['S', 'M', 'L', 'XL', 'Custom'],
                'is_featured' => true,
                'in_stock' => true,
            ],
            [
                'name' => 'Kiki Palazzo Set',
                'slug' => 'kiki-palazzo-set',
                'description' => 'The Kiki Palazzo Set combines comfort and statement style. Crafted from premium Ankara wax, it includes a structured off-shoulder crop top and super-flare palazzo pants. Elasticated waistband on the back offers a flexible and comfortable fit.',
                'price' => 22000.00,
                'sale_price' => 18500.00,
                'category' => 'palazzo-sets',
                'images' => ['images/products/kiki_palazzo.png'],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
                'in_stock' => true,
            ],
            [
                'name' => 'Tiwa Butterfly Dress',
                'slug' => 'tiwa-butterfly-dress',
                'description' => 'Feel weightless and beautiful in the Tiwa Butterfly Dress. A luxurious silk-chiffon blend accented with bold Ankara patterns along the hemline and collar. Fits loosely with a flowy butterfly sleeve, offering comfort and style in one size.',
                'price' => 15000.00,
                'sale_price' => null,
                'category' => 'dresses',
                'images' => ['images/products/tiwa_butterfly.png'],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL', 'Custom'],
                'is_featured' => false,
                'in_stock' => true,
            ],
            [
                'name' => 'Zola Ankara Wrap Dress',
                'slug' => 'zola-ankara-wrap-dress',
                'description' => 'A classic silhouette reimagined in rich African print. The Zola Ankara Wrap Dress features an adjustable waist tie, beautiful structured collar, and pockets. Designed to fit and flatter every body shape, from casual office meetings to evening outings.',
                'price' => 26000.00,
                'sale_price' => null,
                'category' => 'dresses',
                'images' => ['images/products/zola_wrap_dress.png'],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
                'in_stock' => true,
            ],
            [
                'name' => 'Bisi Wide-Leg Jumpsuit',
                'slug' => 'bisi-wide-leg-jumpsuit',
                'description' => 'Modern, bold, and sophisticated. The Bisi Wide-Leg Jumpsuit is a showstopper, featuring a halter neckline, tailored waist, and extra-long wide legs. Made from high-grade cotton Ankara wax print that keeps its shape all day long.',
                'price' => 30000.00,
                'sale_price' => null,
                'category' => 'womens-wear',
                'images' => ['images/products/bisi_jumpsuit.png'],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL', 'Custom'],
                'is_featured' => false,
                'in_stock' => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::updateOrCreate(
                ['slug' => $productData['slug']],
                $productData
            );
        }
    }
}
