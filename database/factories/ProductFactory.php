<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $catalog = [
            'Peralatan Rumah' => [
                'Sedotan Stainless Steel', 'Botol Minum Bambu', 'Sikat Gigi Bambu',
                'Tempat Makan Kaca', 'Tas Belanja Kanvas', 'Sabun Cuci Alami',
                'Spons Cuci Sabut', 'Lilin Aromaterapi Soy', 'Gelas Kopi Reusable',
                'Wadah Penyimpanan Kaca',
            ],
            'Perawatan Diri' => [
                'Sabun Batang Zaitun', 'Sampo Batang Herbal', 'Lip Balm Beeswax',
                'Body Scrub Kopi', 'Minyak Kelapa Murni', 'Masker Wajah Matcha',
                'Deodoran Alami', 'Sisir Kayu', 'Kapas Wajah Cuci Ulang',
                'Menstrual Cup Silikon',
            ],
            'Makanan & Minuman' => [
                'Teh Hijau Organik', 'Madu Hutan Murni', 'Kopi Arabika Organik',
                'Granola Oat Madu', 'Gula Aren Bubuk', 'Keripik Singkong Panggang',
                'Selai Kacang Alami', 'Beras Merah Organik', 'Minyak Zaitun Extra Virgin',
                'Kakao Bubuk Murni',
            ],
            'Tanaman & Berkebun' => [
                'Bibit Tomat Cherry', 'Pot Tanaman Daur Ulang', 'Pupuk Kompos Organik',
                'Benih Kangkung', 'Media Tanam Cocopeat', 'Tanaman Lidah Buaya',
                'Kit Hidroponik Mini', 'Sekop Tanaman Bambu', 'Bibit Cabai Rawit',
                'Terarium Kaca Mini',
            ],
            'Fashion Ramah Lingkungan' => [
                'Kaos Katun Organik', 'Totebag Daur Ulang', 'Topi Rajut Alami',
                'Dompet Kulit Nabati', 'Sandal Karet Daur Ulang', 'Syal Batik Pewarna Alam',
                'Tas Anyaman Pandan', 'Kemeja Linen', 'Kaus Kaki Bambu',
                'Ikat Rambut Kain Perca',
            ],
            'Energi & Gadget' => [
                'Power Bank Tenaga Surya', 'Lampu LED Hemat Energi', 'Charger Solar Portable',
                'Baterai Isi Ulang AA', 'Lampu Taman Tenaga Surya', 'Kipas Mini USB Bambu',
                'Casing HP Biodegradable', 'Kabel Charger Anyaman', 'Speaker Bambu',
                'Senter Dinamo',
            ],
        ];

        $descriptions = [
            'Dibuat dari bahan alami yang aman dan mudah terurai.',
            'Pilihan tepat untuk mengurangi penggunaan plastik sekali pakai.',
            'Tahan lama, mudah dibersihkan, dan bisa dipakai berulang kali.',
            'Diproduksi oleh pengrajin lokal dengan proses ramah lingkungan.',
            'Kemasan minimalis tanpa plastik untuk bumi yang lebih sehat.',
            'Cocok untuk gaya hidup hijau sehari-hari di rumah maupun bepergian.',
            'Bahan berkualitas tinggi dan bebas bahan kimia berbahaya.',
            'Setiap pembelian ikut mendukung gerakan peduli lingkungan.',
        ];

        $category = fake()->randomElement(array_keys($catalog));
        $baseName = fake()->randomElement($catalog[$category]);
        $variant  = fake()->randomElement([
            'Mini', 'Premium', 'Eco Series', 'Set Isi 3', 'Natural', 'Classic', 'Plus', 'Large',
        ]);

        return [
            'name'        => "{$baseName} {$variant}",
            'category'    => $category,
            'price'       => fake()->numberBetween(10, 600) * 500, // Rp 5.000 - Rp 300.000
            'stock'       => fake()->numberBetween(0, 150),
            'description' => fake()->randomElement($descriptions) . ' ' . fake()->randomElement($descriptions),
            'image'       => null,
        ];
    }
}