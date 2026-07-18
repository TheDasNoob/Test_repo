<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function showLoginForm()
    {
        if (session('auth_user')) {
            return redirect()->route('inventory.index');
        }

        return view('inventory.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'password' => 'required',
        ]);

        if ($request->input('id') === 'admin' && $request->input('password') === 'admin123') {
            session(['auth_user' => 'admin']);

            return redirect()->route('inventory.index')->with('success', 'Login berhasil.');
        }

        return back()->withErrors(['login' => 'ID atau password salah.'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->forget('auth_user');

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }

    public function index(Request $request)
    {
        $query = DB::table('data_alat')
            ->leftJoin('kategori_alat', 'data_alat.kategori_id', '=', 'kategori_alat.id')
            ->leftJoin('lokasi_penyimpanan', 'data_alat.lokasi_id', '=', 'lokasi_penyimpanan.id')
            ->leftJoin('supplier', 'data_alat.supplier_id', '=', 'supplier.id')
            ->select(
                'data_alat.*',
                'kategori_alat.nama_kategori',
                'lokasi_penyimpanan.nama_ruangan',
                'supplier.nama_supplier'
            );

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('data_alat.nama_alat', 'like', "%{$search}%")
                  ->orWhere('data_alat.SN', 'like', "%{$search}%")
                  ->orWhere('data_alat.merk', 'like', "%{$search}%")
                  ->orWhere('data_alat.tipe', 'like', "%{$search}%");
            });
        }

        $items = $query->orderByDesc('data_alat.id')->get();

        $legacyItems = InventoryItem::query()
            ->select('id', 'name as nama_alat', 'sku as SN', 'status', 'price as harga')
            ->get()
            ->map(function ($item) {
                $item->merk = '-';
                $item->tipe = '-';
                $item->nama_kategori = '-';
                $item->nama_ruangan = '-';
                $item->nama_supplier = '-';
                $item->kondisi = 'Baik';
                $item->status = $item->status ?? 'Tersedia';

                return $item;
            });

        $categories = DB::table('kategori_alat')->select('id', 'nama_kategori')->get();
        $locations = DB::table('lokasi_penyimpanan')->select('id', 'nama_ruangan')->get();
        $suppliers = DB::table('supplier')->select('id', 'nama_supplier')->get();
        $editingItem = null;

        if (! session('auth_user')) {
            if ($legacyItems->isNotEmpty()) {
                $items = $items->merge($legacyItems);

                return view('inventory.index', compact('items', 'request', 'categories', 'locations', 'suppliers', 'editingItem'));
            }

            return redirect()->route('login');
        }

        return view('inventory.index', compact('items', 'categories', 'locations', 'suppliers', 'editingItem', 'request'));
    }

    public function store(Request $request)
    {
        if (! session('auth_user')) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'tipe' => 'nullable|string|max:255',
            'SN' => 'required|string|max:255|unique:data_alat,SN',
            'kategori_id' => 'nullable|integer',
            'lokasi_id' => 'nullable|integer',
            'supplier_id' => 'nullable|integer',
            'tahun_pembelian' => 'nullable|integer',
            'harga' => 'nullable|numeric',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat,Tidak Berfungsi',
            'status' => 'required|in:Tersedia,Dipinjam,Maintenance,Hilang',
        ]);

        DB::table('data_alat')->insert($validated);

        return redirect()->route('inventory.index')->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! session('auth_user')) {
            return redirect()->route('login');
        }

        $item = DB::table('data_alat')->where('id', $id)->first();

        if (! $item) {
            return redirect()->route('inventory.index')->with('error', 'Data tidak ditemukan.');
        }

        $items = DB::table('data_alat')
            ->leftJoin('kategori_alat', 'data_alat.kategori_id', '=', 'kategori_alat.id')
            ->leftJoin('lokasi_penyimpanan', 'data_alat.lokasi_id', '=', 'lokasi_penyimpanan.id')
            ->leftJoin('supplier', 'data_alat.supplier_id', '=', 'supplier.id')
            ->select(
                'data_alat.*',
                'kategori_alat.nama_kategori',
                'lokasi_penyimpanan.nama_ruangan',
                'supplier.nama_supplier'
            )
            ->orderByDesc('data_alat.id')
            ->get();

        $categories = DB::table('kategori_alat')->select('id', 'nama_kategori')->get();
        $locations = DB::table('lokasi_penyimpanan')->select('id', 'nama_ruangan')->get();
        $suppliers = DB::table('supplier')->select('id', 'nama_supplier')->get();

        return view('inventory.index', compact('items', 'categories', 'locations', 'suppliers', 'item'))->with('editingItem', $item);
    }

    public function update(Request $request, $id)
    {
        if (! session('auth_user')) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'tipe' => 'nullable|string|max:255',
            'SN' => 'required|string|max:255|unique:data_alat,SN,' . $id,
            'kategori_id' => 'nullable|integer',
            'lokasi_id' => 'nullable|integer',
            'supplier_id' => 'nullable|integer',
            'tahun_pembelian' => 'nullable|integer',
            'harga' => 'nullable|numeric',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat,Tidak Berfungsi',
            'status' => 'required|in:Tersedia,Dipinjam,Maintenance,Hilang',
        ]);

        DB::table('data_alat')->where('id', $id)->update($validated);

        return redirect()->route('inventory.index')->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (! session('auth_user')) {
            return redirect()->route('login');
        }

        DB::table('data_alat')->where('id', $id)->delete();

        return redirect()->route('inventory.index')->with('success', 'Data alat berhasil dihapus.');
    }
}
