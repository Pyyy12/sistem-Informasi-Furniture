<?php
namespace Database\Seeders;

use App\Models\Furniture;
use Illuminate\Database\Seeder;

class FurnitureSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_barang' => 'Kursi Minimalis Scandi',
                'kategori' => 'Kursi',
                'deskripsi' => 'Kursi kayu jati dengan balutan kain linen premium yang nyaman.',
                'harga' => 1250000,
                'stok' => 10,
            ],
            [
                'nama_barang' => 'Meja Makan Solid Wood',
                'kategori' => 'Meja',
                'deskripsi' => 'Meja makan kapasitas 6 orang dari kayu mahoni pilihan.',
                'harga' => 4500000,
                'stok' => 5,
            ],
            [
                'nama_barang' => 'Lemari Pakaian 3 Pintu',
                'kategori' => 'Lemari',
                'deskripsi' => 'Lemari luas dengan finishing cat duco putih yang elegan.',
                'harga' => 3200000,
                'stok' => 3,
            ],
            [
                'nama_barang' => 'Sofa Velvet Maroon',
                'kategori' => 'Sofa',
                'deskripsi' => 'Sofa empuk dengan kain beludru merah mewah, cocok untuk ruang tamu.',
                'harga' => 5800000,
                'stok' => 2,
            ],
        ];

        foreach ($data as $item) {
            Furniture::create($item);
        }
    }
}   