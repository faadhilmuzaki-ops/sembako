<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SembakoController extends Controller
{
    // --- AUTH LOGIN / LOGOUT ---
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin'));
        }

        return back()->with('error', 'Email atau password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('katalog');
    }

    // --- HALAMAN PROMOSI & KATALOG ---
    public function katalog(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('cari')) {
            $query->where('nama_barang', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $barangs = $query->orderBy('nama_barang', 'asc')->get();
        return view('katalog', compact('barangs'));
    }

    // --- HALAMAN ADMIN INVENTARIS ---
    public function admin(Request $request)
    {
        $query = Barang::orderBy('created_at', 'desc');

        if ($request->filled('filter') && $request->filter === 'menipis') {
            $query->where('stok', '<=', 5);
        }

        $barangs = $query->get();
        $semuaBarang = Barang::orderBy('nama_barang', 'asc')->get();
        $transaksis = TransaksiStok::with('barang')->latest()->take(10)->get();
        $stokMenipis = Barang::where('stok', '<=', 5)->count();

        return view('admin', compact('barangs', 'semuaBarang', 'transaksis', 'stokMenipis'));
    }

    // --- TAMBAH BARANG + UPLOAD FOTO ---
    public function storeBarang(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string',
            'harga'       => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Barang::create($data);

        return redirect()->route('admin')->with('sukses', 'Produk sembako berhasil ditambahkan!');
    }

    // --- HALAMAN EDIT & UPDATE BARANG ---
    public function editBarang($id)
    {
        $barang = Barang::findOrFail($id);
        return view('edit_barang', compact('barang'));
    }

    public function updateBarang(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string',
            'satuan'      => 'required|string',
            'harga'       => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($barang->gambar) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $barang->update($data);

        return redirect()->route('admin')->with('sukses', 'Data produk berhasil diperbarui!');
    }

    // --- TRANSAKSI STOK MASUK / KELUAR ---
    public function storeTransaksi(Request $request)
    {
        $request->validate([
            'barang_id'  => 'required|exists:barangs,id',
            'jenis'      => 'required|in:masuk,keluar',
            'jumlah'     => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->jenis === 'keluar' && $barang->stok < $request->jumlah) {
            return redirect()->route('admin')->with('error', 'Stok tidak mencukupi untuk pengeluaran barang!');
        }

        if ($request->jenis === 'masuk') {
            $barang->increment('stok', $request->jumlah);
        } else {
            $barang->decrement('stok', $request->jumlah);
        }

        TransaksiStok::create($request->all());

        return redirect()->route('admin')->with('sukses', 'Riwayat stok berhasil diperbarui!');
    }

    // --- HAPUS BARANG ---
    public function destroyBarang($id)
    {
        $barang = Barang::findOrFail($id);
        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }
        $barang->delete();

        return redirect()->route('admin')->with('sukses', 'Barang berhasil dihapus.');
    }
}