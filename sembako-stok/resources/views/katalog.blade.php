<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Sembako Berkah - Katalog & Info Stok UMKM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-50 text-slate-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-sky-700">SembakoBerkah</h1>
                <p class="text-xs text-slate-500">UMKM Grosir & Eceran Kebutuhan Pokok</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="#profil-toko" class="hidden sm:inline text-sm text-slate-600 hover:text-sky-600">Lokasi & Jam Buka</a>
                <a href="{{ route('admin') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm px-4 py-2 rounded-lg font-medium transition">
                    {{ Auth::check() ? 'Dashboard Admin' : 'Login Admin' }}
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Banner Promosi -->
    <section class="bg-gradient-to-r from-sky-600 to-cyan-500 text-white py-12 px-4">
        <div class="max-w-6xl mx-auto text-center">
            <span class="bg-white/20 text-xs uppercase tracking-wider px-3 py-1 rounded-full">Update Stok Gudang Real-Time</span>
            <h2 class="text-3xl md:text-4xl font-bold mt-3">Belanja Sembako Lengkap, Harga Bersahabat</h2>
            <p class="mt-2 text-sky-100 max-w-xl mx-auto">Cek ketersediaan stok beras, minyak goreng, gula, dan kebutuhan dapur langsung dari toko kami sebelum datang atau pesan antar.</p>
        </div>
    </section>

    <!-- Filter & Pencarian -->
    <section class="max-w-6xl mx-auto px-4 -mt-6 w-full">
        <form action="{{ route('katalog') }}" method="GET" class="bg-white p-4 rounded-xl shadow-md flex flex-col md:flex-row gap-3">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama sembako (misal: Beras, Minyak)..." class="flex-1 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-sky-500">
            <select name="kategori" class="border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-sky-500">
                <option value="">Semua Kategori</option>
                <option value="Beras" {{ request('kategori') == 'Beras' ? 'selected' : '' }}>Beras</option>
                <option value="Minyak Goreng" {{ request('kategori') == 'Minyak Goreng' ? 'selected' : '' }}>Minyak Goreng</option>
                <option value="Gula & Tepung" {{ request('kategori') == 'Gula & Tepung' ? 'selected' : '' }}>Gula & Tepung</option>
                <option value="Mie & Makanan Instan" {{ request('kategori') == 'Mie & Makanan Instan' ? 'selected' : '' }}>Mie & Makanan Instan</option>
                <option value="Telur & Bumbu" {{ request('kategori') == 'Telur & Bumbu' ? 'selected' : '' }}>Telur & Bumbu</option>
            </select>
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white px-6 py-2 rounded-lg text-sm font-medium">Cari Produk</button>
        </form>
    </section>

    <!-- Info Promo UMKM -->
    <section class="max-w-6xl mx-auto px-4 mt-8 w-full">
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="bg-amber-500 text-white text-xs font-bold px-2.5 py-1 rounded">PROMO UMKM</span>
                <p class="text-sm text-amber-900 font-medium">Gratis ongkir pengantaran area sekitar untuk pembelian minimal Rp 150.000!</p>
            </div>
            <span class="text-xs text-amber-700">Buka Setiap Hari: 07.00 – 21.00 WIB</span>
        </div>
    </section>

    <!-- Katalog Produk -->
    <main class="max-w-6xl mx-auto px-4 py-8 flex-1 w-full">
        @if($barangs->isEmpty())
            <div class="text-center py-12 bg-white rounded-xl border border-slate-200">
                <p class="text-slate-500">Produk sembako tidak ditemukan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($barangs as $item)
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <!-- Ilustrasi SVG Warna-warni per Kategori (Offline Safe) -->
                        <div class="h-40 relative overflow-hidden flex flex-col items-center justify-center
                            @if($item->kategori == 'Beras') bg-amber-100 text-amber-700
                            @elseif($item->kategori == 'Minyak Goreng') bg-yellow-100 text-yellow-700
                            @elseif($item->kategori == 'Gula & Tepung') bg-sky-100 text-sky-700
                            @elseif($item->kategori == 'Mie & Makanan Instan') bg-orange-100 text-orange-700
                            @else bg-emerald-100 text-emerald-700 @endif">

                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-12 h-12 mb-1.5 opacity-85" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                                <span class="text-xs font-bold uppercase tracking-wider">{{ $item->kategori }}</span>
                            @endif

                            <!-- Badge Status Stok -->
                            <div class="absolute top-2.5 right-2.5">
                                @if($item->stok > 5)
                                    <span class="text-xs font-semibold bg-emerald-600 text-white px-2.5 py-1 rounded-md shadow-sm">Tersedia: {{ $item->stok }} {{ $item->satuan }}</span>
                                @elseif($item->stok > 0)
                                    <span class="text-xs font-semibold bg-amber-500 text-white px-2.5 py-1 rounded-md shadow-sm">Sisa {{ $item->stok }} {{ $item->satuan }}</span>
                                @else
                                    <span class="text-xs font-semibold bg-rose-600 text-white px-2.5 py-1 rounded-md shadow-sm">Stok Habis</span>
                                @endif
                            </div>
                        </div>

                        <div class="p-4">
                            <span class="text-xs font-medium text-sky-600">{{ $item->kategori }}</span>
                            <h3 class="font-bold text-base text-slate-800 mt-0.5">{{ $item->nama_barang }}</h3>
                            <p class="text-xs text-slate-400">Kode: {{ $item->kode_barang }}</p>
                        </div>
                    </div>

                    <div class="px-4 pb-4 pt-3 border-t border-slate-100">
                        <p class="text-lg font-bold text-sky-700">Rp {{ number_format($item->harga, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">/ {{ $item->satuan }}</span></p>
                        
                        @if($item->stok > 0)
                            <a href="https://wa.me/6281234567890?text=Halo%20Toko%20Sembako%20Berkah,%20saya%20mau%20pesan%20{{ urlencode($item->nama_barang) }}" target="_blank" class="mt-3 block text-center bg-emerald-600 hover:bg-emerald-700 text-white text-sm py-2 rounded-lg font-medium transition">
                                Pesan via WhatsApp
                            </a>
                        @else
                            <button disabled class="mt-3 w-full bg-slate-200 text-slate-400 text-sm py-2 rounded-lg font-medium cursor-not-allowed">
                                Stok Sedang Kosong
                            </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </main>

    <!-- Footer Profil UMKM -->
    <footer id="profil-toko" class="bg-slate-900 text-slate-300 py-10 px-4 mt-12">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <h4 class="text-white font-bold text-lg mb-2">Toko Sembako Berkah</h4>
                <p class="text-slate-400 leading-relaxed">Menyediakan kebutuhan pokok harian dan grosir warung dengan harga jujur, timbangan pas, dan stok terpantau setiap hari.</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-2">Alamat & Jam Operasional</h4>
                <p class="text-slate-400">Jl. Raya Pasar Induk No. 12, Wonosobo, Jawa Tengah</p>
                <p class="text-slate-400 mt-1">Senin – Minggu: 07.00 – 21.00 WIB</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-2">Layanan Pesan Antar</h4>
                <p class="text-slate-400">WhatsApp: 0812-3456-7890</p>
                <p class="text-slate-400 mt-1">Melayani pembelian eceran & partai warung.</p>
            </div>
        </div>
    </footer>

</body>
</html>