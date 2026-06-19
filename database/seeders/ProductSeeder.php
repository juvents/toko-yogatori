<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'Brownies Coklat Fudgy',
                'harga'       => 45000,
                'deskripsi'   => 'Brownies coklat lembut dengan tekstur fudgy yang kaya rasa. Dibuat dari dark chocolate pilihan dan mentega premium. Cocok untuk hadiah atau camilan keluarga.',
                'gambar'      => null,
            ],
            [
                'nama_produk' => 'Bolu Kukus Pandan',
                'harga'       => 35000,
                'deskripsi'   => 'Bolu kukus pandan dengan aroma daun pandan segar alami. Tekstur lembut dan fluffy dengan warna hijau cantik. Tersedia dalam kotak isi 12 pcs.',
                'gambar'      => null,
            ],
            [
                'nama_produk' => 'Nastar Keju Premium',
                'harga'       => 75000,
                'deskripsi'   => 'Nastar isi selai nanas homemade dengan taburan keju parmesan di atas. Renyah di luar, lembut di dalam. Per toples isi 30 pcs.',
                'gambar'      => null,
            ],
            [
                'nama_produk' => 'Kue Lapis Legit',
                'harga'       => 120000,
                'deskripsi'   => 'Lapis legit spesial dengan 18 lapisan sempurna. Menggunakan rempah pilihan dan telur segar berkualitas tinggi. Ukuran 20x20cm.',
                'gambar'      => null,
            ],
            [
                'nama_produk' => 'Cheesecake Strawberry',
                'harga'       => 90000,
                'deskripsi'   => 'No-bake cheesecake dengan topping saus strawberry segar. Krim keju yang creamy dengan tekstur yang lembut. Diameter 20cm, tersedia whole atau slice.',
                'gambar'      => null,
            ],
            [
                'nama_produk' => 'Cookies Oatmeal Raisin',
                'harga'       => 40000,
                'deskripsi'   => 'Cookies oatmeal dengan kismis manis. Crispy di tepi, chewy di tengah. Pilihan sehat yang tetap lezat. Per toples isi 20 pcs.',
                'gambar'      => null,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['nama_produk' => $product['nama_produk']],
                $product
            );
        }

        $this->command->info('✅ Product seeder berhasil: ' . count($products) . ' produk ditambahkan.');
    }
}