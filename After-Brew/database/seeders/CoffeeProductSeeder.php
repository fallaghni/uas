<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;

class CoffeeProductSeeder extends Seeder
{
    public function run(): void
    {
        $catArabica = Category::firstOrCreate(
            ['slug' => 'arabica-single-origin'],
            ['name' => 'Arabica Single Origin', 'description' => 'Biji kopi Arabika murni dari satu daerah asal dengan karakter rasa khas.']
        );

        $catSpecialty = Category::firstOrCreate(
            ['slug' => 'specialty-process'],
            ['name' => 'Specialty Process', 'description' => 'Biji kopi dengan proses fermentasi khusus menghasilkan aroma buah yang unik.']
        );

        $supGayo = Supplier::firstOrCreate(
            ['name' => 'Koperasi Kopi Gayo'],
            ['origin_region' => 'Aceh Tengah, Sumatra', 'contact_phone' => '081265001122', 'address' => 'Takengon, Aceh Tengah']
        );

        $supBali = Supplier::firstOrCreate(
            ['name' => 'Roastery Kintamani Bali'],
            ['origin_region' => 'Kintamani, Bali', 'contact_phone' => '081338004455', 'address' => 'Bangli, Kintamani, Bali']
        );

        $supToraja = Supplier::firstOrCreate(
            ['name' => 'Petani Kopi Toraja'],
            ['origin_region' => 'Tana Toraja, Sulawesi Selatan', 'contact_phone' => '081144229900', 'address' => 'Rantepao, Tana Toraja']
        );

        $products = [
            [
                'name'        => 'Gayo Watermelon',
                'category_id' => $catSpecialty->id,
                'supplier_id' => $supGayo->id,
                'roast_level' => 'Light Roast',
                'weight_gram' => 250,
                'price'       => 135000,
                'stock'       => 25,
                'image'       => 'products/gayo-watermelon.jpg',
                'description' => 'Biji kopi Arabika Gayo dengan proses fermentasi khusus menghasilkan aroma semangka segar, manis, dan keasaman cerah.',
            ],
            [
                'name'        => 'Aceh Gayo',
                'category_id' => $catArabica->id,
                'supplier_id' => $supGayo->id,
                'roast_level' => 'Medium Roast',
                'weight_gram' => 250,
                'price'       => 95000,
                'stock'       => 30,
                'image'       => 'products/aceh-gayo.jpg',
                'description' => 'Arabika Aceh Gayo klasik dengan body tebal, aroma rempah, dark chocolate, dan aftertaste bersih.',
            ],
            [
                'name'        => 'Bali Kintamani',
                'category_id' => $catArabica->id,
                'supplier_id' => $supBali->id,
                'roast_level' => 'Light Roast',
                'weight_gram' => 250,
                'price'       => 105000,
                'stock'       => 20,
                'image'       => 'products/bali-kintamani.jpg',
                'description' => 'Biji kopi dataran tinggi Kintamani dengan cita rasa citrus segar, floral, dan tingkat keasaman seimbang.',
            ],
            [
                'name'        => 'Toraja',
                'category_id' => $catArabica->id,
                'supplier_id' => $supToraja->id,
                'roast_level' => 'Medium-Dark',
                'weight_gram' => 250,
                'price'       => 110000,
                'stock'       => 25,
                'image'       => 'products/toraja.jpg',
                'description' => 'Kopi khas pegunungan Sulawesi Selatan dengan karakter earthy, herbal, karamel, dan low acidity.',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}