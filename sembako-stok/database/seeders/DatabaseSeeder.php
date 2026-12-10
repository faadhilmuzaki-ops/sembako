<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Barang;
use App\Models\TransaksiStok;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Default
        User::create([
            'name'     => 'Pemilik Toko Sembako',
            'email'    => 'admin@sembako.com',
            'password' => Hash::make('password'),
        ]);

        // Data 15 Barang Sembako (3 per kategori)
        $barangs = [
            ['kode_barang' => 'BRS-01', 'nama_barang' => 'Beras Pandan Wangi 5 Kg', 'kategori' => 'Beras', 'stok' => 25, 'satuan' => 'Sak', 'harga' => 74000],
            ['kode_barang' => 'BRS-02', 'nama_barang' => 'Beras Medium IR64 10 Kg', 'kategori' => 'Beras', 'stok' => 4, 'satuan' => 'Sak', 'harga' => 135000],
            ['kode_barang' => 'BRS-03', 'nama_barang' => 'Beras Ketan Putih 1 Kg', 'kategori' => 'Beras', 'stok' => 15, 'satuan' => 'Bungkus', 'harga' => 18500],
            ['kode_barang' => 'MYK-01', 'nama_barang' => 'Minyak Goreng Kita 1 Liter', 'kategori' => 'Minyak Goreng', 'stok' => 40, 'satuan' => 'Pouch', 'harga' => 16500],
            ['kode_barang' => 'MYK-02', 'nama_barang' => 'Minyak Goreng Bimoli 2 Liter', 'kategori' => 'Minyak Goreng', 'stok' => 0, 'satuan' => 'Pouch', 'harga' => 38000],
            ['kode_barang' => 'MYK-03', 'nama_barang' => 'Minyak Goreng SunCo 2 Liter', 'kategori' => 'Minyak Goreng', 'stok' => 14, 'satuan' => 'Pouch', 'harga' => 39500],
            ['kode_barang' => 'GUL-01', 'nama_barang' => 'Gula Pasir Gulaku 1 Kg', 'kategori' => 'Gula & Tepung', 'stok' => 30, 'satuan' => 'Bungkus', 'harga' => 17500],
            ['kode_barang' => 'TPG-01', 'nama_barang' => 'Tepung Terigu Segitiga Biru 1 Kg', 'kategori' => 'Gula & Tepung', 'stok' => 18, 'satuan' => 'Bungkus', 'harga' => 13000],
            ['kode_barang' => 'TPG-02', 'nama_barang' => 'Tepung Tapioka Rose Brand 500 Gr', 'kategori' => 'Gula & Tepung', 'stok' => 5, 'satuan' => 'Bungkus', 'harga' => 8500],
            ['kode_barang' => 'MIE-01', 'nama_barang' => 'Indomie Goreng 1 Dus (40 Pcs)', 'kategori' => 'Mie & Makanan Instan', 'stok' => 12, 'satuan' => 'Dus', 'harga' => 118000],
            ['kode_barang' => 'MIE-02', 'nama_barang' => 'Mie Sedaap Soto 1 Dus (40 Pcs)', 'kategori' => 'Mie & Makanan Instan', 'stok' => 9, 'satuan' => 'Dus', 'harga' => 114000],
            ['kode_barang' => 'SRD-01', 'nama_barang' => 'Sarden ABC Saus Tomat 425 Gr', 'kategori' => 'Mie & Makanan Instan', 'stok' => 22, 'satuan' => 'Kaleng', 'harga' => 23000],
            ['kode_barang' => 'TLR-01', 'nama_barang' => 'Telur Ayam Negeri', 'kategori' => 'Telur & Bumbu', 'stok' => 3, 'satuan' => 'Kg', 'harga' => 28000],
            ['kode_barang' => 'BMB-01', 'nama_barang' => 'Kecap Manis Bango 520 Ml', 'kategori' => 'Telur & Bumbu', 'stok' => 16, 'satuan' => 'Pouch', 'harga' => 24500],
            ['kode_barang' => 'BMB-02', 'nama_barang' => 'Garam Beryodium Cap Kapal 250 Gr', 'kategori' => 'Telur & Bumbu', 'stok' => 35, 'satuan' => 'Bungkus', 'harga' => 3500],
        ];

        foreach ($barangs as $item) {
            $barang = Barang::create($item);

            TransaksiStok::create([
                'barang_id'  => $barang->id,
                'jenis'      => 'masuk',
                'jumlah'     => $item['stok'] > 0 ? $item['stok'] : 10,
                'keterangan' => 'Stok awal kulakan dari agen grosir',
            ]);
        }

        $bimoli = Barang::where('kode_barang', 'MYK-02')->first();
        if ($bimoli) {
            TransaksiStok::create([
                'barang_id'  => $bimoli->id,
                'jenis'      => 'keluar',
                'jumlah'     => 10,
                'keterangan' => 'Terjual habis borongan warung makan',
            ]);
        }
    }
}