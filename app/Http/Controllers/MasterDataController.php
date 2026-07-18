<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterDataController extends Controller
{
    protected function ensureAuth()
    {
        if (! session('auth_user')) {
            abort(403);
        }
    }

    public function categories()
    {
        $this->ensureAuth();

        $items = DB::table('kategori_alat')->orderByDesc('id')->get();

        return view('master.categories', compact('items'));
    }

    public function storeCategory(Request $request)
    {
        $this->ensureAuth();

        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        DB::table('kategori_alat')->insert([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('master.categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, $id)
    {
        $this->ensureAuth();

        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        DB::table('kategori_alat')->where('id', $id)->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('master.categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory($id)
    {
        $this->ensureAuth();

        DB::table('kategori_alat')->where('id', $id)->delete();

        return redirect()->route('master.categories')->with('success', 'Kategori berhasil dihapus.');
    }

    public function locations()
    {
        $this->ensureAuth();

        $items = DB::table('lokasi_penyimpanan')->orderByDesc('id')->get();

        return view('master.locations', compact('items'));
    }

    public function storeLocation(Request $request)
    {
        $this->ensureAuth();

        $request->validate([
            'nama_ruangan' => 'required|string|max:100',
            'gedung' => 'nullable|string|max:50',
            'lantai' => 'nullable|string|max:20',
            'keterangan' => 'nullable|string',
        ]);

        DB::table('lokasi_penyimpanan')->insert([
            'nama_ruangan' => $request->nama_ruangan,
            'gedung' => $request->gedung,
            'lantai' => $request->lantai,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('master.locations')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function updateLocation(Request $request, $id)
    {
        $this->ensureAuth();

        $request->validate([
            'nama_ruangan' => 'required|string|max:100',
            'gedung' => 'nullable|string|max:50',
            'lantai' => 'nullable|string|max:20',
            'keterangan' => 'nullable|string',
        ]);

        DB::table('lokasi_penyimpanan')->where('id', $id)->update([
            'nama_ruangan' => $request->nama_ruangan,
            'gedung' => $request->gedung,
            'lantai' => $request->lantai,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('master.locations')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroyLocation($id)
    {
        $this->ensureAuth();

        DB::table('lokasi_penyimpanan')->where('id', $id)->delete();

        return redirect()->route('master.locations')->with('success', 'Lokasi berhasil dihapus.');
    }

    public function suppliers()
    {
        $this->ensureAuth();

        $items = DB::table('supplier')->orderByDesc('id')->get();

        return view('master.suppliers', compact('items'));
    }

    public function storeSupplier(Request $request)
    {
        $this->ensureAuth();

        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'kontak_person' => 'nullable|string|max:100',
        ]);

        DB::table('supplier')->insert([
            'nama_supplier' => $request->nama_supplier,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'email' => $request->email,
            'kontak_person' => $request->kontak_person,
        ]);

        return redirect()->route('master.suppliers')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function updateSupplier(Request $request, $id)
    {
        $this->ensureAuth();

        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'kontak_person' => 'nullable|string|max:100',
        ]);

        DB::table('supplier')->where('id', $id)->update([
            'nama_supplier' => $request->nama_supplier,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'email' => $request->email,
            'kontak_person' => $request->kontak_person,
        ]);

        return redirect()->route('master.suppliers')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroySupplier($id)
    {
        $this->ensureAuth();

        DB::table('supplier')->where('id', $id)->delete();

        return redirect()->route('master.suppliers')->with('success', 'Supplier berhasil dihapus.');
    }
}
