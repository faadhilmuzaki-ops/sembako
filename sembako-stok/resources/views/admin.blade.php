<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Inventaris - SembakoBerkah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">

    <!-- Navbar -->
    <nav class="bg-slate-900 text-white px-6 py-4 flex flex-wrap justify-between items-center gap-3 print:hidden">
        <div class="font-bold text-lg">Panel Inventaris UMKM Sembako</div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="text-sm bg-slate-700 hover:bg-slate-600 px-3.5 py-2 rounded-lg">Cetak Laporan</button>
            <a href="{{ route('katalog') }}" class="text-sm bg-sky-600 hover:bg-sky-500 px-3.5 py-2 rounded-lg">Lihat Web Promosi</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm bg-rose-600 hover:bg-rose-500 px-3.5 py-2 rounded-lg">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 py-8">

        @if(session('sukses'))
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg mb-6 text-sm print:hidden">
                {{ session('sukses') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-100 border border-rose-300 text-rose-800 px-4 py-3 rounded-lg mb-6 text-sm print:hidden">
                {{ session('error') }}
            </div>
        @endif

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Total Jenis Produk</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $semuaBarang->count() }} Item</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Total Keseluruhan Stok</p>
                <p class="text-2xl font-bold text-sky-600 mt-1">{{ $semuaBarang->sum('stok') }} Unit</p>
            </div>
            <a href="{{ route('admin', ['filter' => 'menipis']) }}" class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 hover:border-rose-400 transition block">
                <p class="text-sm text-slate-500">Stok Menipis (&le; 5) <span class="text-xs text-rose-500">(Klik untuk filter)</span></p>
                <p class="text-2xl font-bold text-rose-600 mt-1">{{ $stokMenipis }} Item</p>
            </a>
        </div>

        <!-- Form Input (Disembunyikan saat Print) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8 print:hidden">
            
            <!-- Form 1: Tambah Barang Baru + Foto -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h2 class="font-bold text-lg mb-4 text-slate-800">1. Tambah Produk Sembako Baru</h2>
                <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" name="kode_barang" placeholder="Kode (misal: BRS-04)" required class="border rounded-lg px-3 py-2 text-sm w-full">
                        <select name="kategori" required class="border rounded-lg px-3 py-2 text-sm w-full">
                            <option value="Beras">Beras</option>
                            <option value="Minyak Goreng">Minyak Goreng</option>
                            <option value="Gula & Tepung">Gula & Tepung</option>
                            <option value="Mie & Makanan Instan">Mie & Makanan Instan</option>
                            <option value="Telur & Bumbu">Telur & Bumbu</option>
                        </select>
                    </div>
                    <input type="text" name="nama_barang" placeholder="Nama Barang (misal: Beras Rojolele 5Kg)" required class="border rounded-lg px-3 py-2 text-sm w-full">
                    <div class="grid grid-cols-3 gap-3">
                        <input type="number" name="stok" placeholder="Stok Awal" min="0" required class="border rounded-lg px-3 py-2 text-sm w-full">
                        <input type="text" name="satuan" placeholder="Satuan (Sak/Dus)" required class="border rounded-lg px-3 py-2 text-sm w-full">
                        <input type="number" name="harga" placeholder="Harga (Rp)" min="0" required class="border rounded-lg px-3 py-2 text-sm w-full">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Foto Produk (Opsional, JPG/PNG maks 2MB)</label>
                        <input type="file" name="gambar" accept="image/*" class="border rounded-lg px-3 py-1.5 text-xs w-full">
                    </div>
                    <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white py-2 rounded-lg text-sm font-medium">Simpan Produk</button>
                </form>
            </div>

            <!-- Form 2: Catat Stok Masuk / Keluar -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h2 class="font-bold text-lg mb-4 text-slate-800">2. Catat Stok Masuk / Keluar</h2>
                <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <select name="barang_id" required class="border rounded-lg px-3 py-2 text-sm w-full">
                        <option value="">-- Pilih Barang Sembako --</option>
                        @foreach($semuaBarang as $b)
                            <option value="{{ $b->id }}">{{ $b->kode_barang }} - {{ $b->nama_barang }} (Sisa: {{ $b->stok }} {{ $b->satuan }})</option>
                        @endforeach
                    </select>
                    <div class="grid grid-cols-2 gap-3">
                        <select name="jenis" required class="border rounded-lg px-3 py-2 text-sm w-full">
                            <option value="masuk">Stok Masuk (+ Kulakan)</option>
                            <option value="keluar">Stok Keluar (- Terjual/Rusak)</option>
                        </select>
                        <input type="number" name="jumlah" placeholder="Jumlah" min="1" required class="border rounded-lg px-3 py-2 text-sm w-full">
                    </div>
                    <input type="text" name="keterangan" placeholder="Keterangan (misal: Kulakan Agen / Terjual Eceran)" class="border rounded-lg px-3 py-2 text-sm w-full">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-lg text-sm font-medium">Update Stok Sekarang</button>
                </form>
            </div>

        </div>

        <!-- Tabel Daftar Stok Barang -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <span class="font-bold">Daftar Inventaris Barang Sembako</span>
                @if(request('filter') == 'menipis')
                    <a href="{{ route('admin') }}" class="text-xs text-sky-600 hover:underline print:hidden">Tampilkan Semua Barang</a>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Kode</th>
                            <th class="px-6 py-3">Nama Barang</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Harga</th>
                            <th class="px-6 py-3">Sisa Stok</th>
                            <th class="px-6 py-3 print:hidden">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($barangs as $barang)
                        <tr>
                            <td class="px-6 py-3 font-medium">{{ $barang->kode_barang }}</td>
                            <td class="px-6 py-3 flex items-center gap-3">
                                @if($barang->gambar)
                                    <img src="{{ asset('storage/' . $barang->gambar) }}" class="w-9 h-9 rounded object-cover border">
                                @endif
                                <span>{{ $barang->nama_barang }}</span>
                            </td>
                            <td class="px-6 py-3">{{ $barang->kategori }}</td>
                            <td class="px-6 py-3">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2.5 py-1 rounded text-xs font-semibold {{ $barang->stok <= 5 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $barang->stok }} {{ $barang->satuan }}
                                </span>
                            </td>
                            <td class="px-6 py-3 print:hidden">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('barang.edit', $barang->id) }}" class="text-sky-600 hover:underline text-xs font-medium">Edit</a>
                                    <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline text-xs">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi Terakhir -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 font-bold">10 Riwayat Keluar-Masuk Stok Terakhir</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Waktu</th>
                            <th class="px-6 py-3">Barang</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($transaksis as $trx)
                        <tr>
                            <td class="px-6 py-3 text-slate-500">{{ $trx->created_at->format('d M Y H:i') }}</td>
                            <td class="px-6 py-3 font-medium">{{ $trx->barang->nama_barang }}</td>
                            <td class="px-6 py-3">
                                @if($trx->jenis == 'masuk')
                                    <span class="bg-sky-100 text-sky-700 px-2 py-0.5 rounded text-xs font-semibold">Masuk (+)</span>
                                @else
                                    <span class="bg-amber-100 text-amber-700 px-2 py-0.5 rounded text-xs font-semibold">Keluar (-)</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 font-bold">{{ $trx->jumlah }} {{ $trx->barang->satuan }}</td>
                            <td class="px-6 py-3 text-slate-500">{{ $trx->keterangan ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>