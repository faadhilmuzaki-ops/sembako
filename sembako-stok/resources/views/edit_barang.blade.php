<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - SembakoBerkah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen py-10 px-4">

    <div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold text-slate-800">Edit Data Produk Sembako</h1>
            <a href="{{ route('admin') }}" class="text-sm text-slate-500 hover:text-slate-800">Batal</a>
        </div>

        <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kode Barang</label>
                    <input type="text" name="kode_barang" value="{{ $barang->kode_barang }}" required class="border rounded-lg px-3 py-2 text-sm w-full">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
                    <select name="kategori" required class="border rounded-lg px-3 py-2 text-sm w-full">
                        @foreach(['Beras', 'Minyak Goreng', 'Gula & Tepung', 'Mie & Makanan Instan', 'Telur & Bumbu'] as $kat)
                            <option value="{{ $kat }}" {{ $barang->kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" required class="border rounded-lg px-3 py-2 text-sm w-full">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Satuan</label>
                    <input type="text" name="satuan" value="{{ $barang->satuan }}" required class="border rounded-lg px-3 py-2 text-sm w-full">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Harga Jual (Rp)</label>
                    <input type="number" name="harga" value="{{ $barang->harga }}" min="0" required class="border rounded-lg px-3 py-2 text-sm w-full">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Ganti Foto Produk (Opsional)</label>
                @if($barang->gambar)
                    <img src="{{ asset('storage/' . $barang->gambar) }}" alt="Foto Produk" class="w-24 h-24 object-cover rounded-lg mb-2 border">
                @endif
                <input type="file" name="gambar" accept="image/*" class="border rounded-lg px-3 py-2 text-sm w-full">
            </div>

            <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white py-2.5 rounded-lg text-sm font-medium">
                Simpan Perubahan
            </button>
        </form>
    </div>

</body>
</html>