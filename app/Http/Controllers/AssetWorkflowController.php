<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetWorkflowController extends Controller
{
    protected function ensureAuth()
    {
        if (! session('auth_user')) {
            abort(403);
        }
    }

    public function transfers()
    {
        $this->ensureAuth();

        $transfers = DB::table('peminjaman')
            ->join('data_alat', 'peminjaman.alat_id', '=', 'data_alat.id')
            ->join('user', 'peminjaman.user_id', '=', 'user.id')
            ->select('peminjaman.*', 'data_alat.nama_alat', 'data_alat.SN', 'user.nama as user_name', 'user.role as user_role')
            ->orderByDesc('peminjaman.id')
            ->get();

        $items = DB::table('data_alat')->select('id', 'nama_alat', 'SN')->get();
        $users = DB::table('user')->select('id', 'nama', 'role')->get();
        $locations = DB::table('lokasi_penyimpanan')->select('id', 'nama_ruangan')->get();

        return view('workflow.transfers', compact('transfers', 'items', 'users', 'locations'));
    }

    public function storeTransfer(Request $request)
    {
        $this->ensureAuth();

        $request->validate([
            'alat_id' => 'required|integer',
            'user_id' => 'required|integer',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali_rencana' => 'required|date',
            'status' => 'required|in:Dipinjam,Dikembalikan,Terlambat',
            'keperluan' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        DB::table('peminjaman')->insert([
            'alat_id' => $request->alat_id,
            'user_id' => $request->user_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
            'tgl_kembali_aktual' => $request->tgl_kembali_aktual ?? null,
            'status' => $request->status,
            'keperluan' => $request->keperluan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('workflow.transfers')->with('success', 'Pemindahan alat berhasil dicatat.');
    }

    public function destroyTransfer($id)
    {
        $this->ensureAuth();

        DB::table('peminjaman')->where('id', $id)->delete();

        return redirect()->route('workflow.transfers')->with('success', 'Riwayat pemindahan dihapus.');
    }

    public function maintenance(Request $request)
    {
        $this->ensureAuth();

        $records = DB::table('maintenance')
            ->join('data_alat', 'maintenance.alat_id', '=', 'data_alat.id')
            ->select('maintenance.*', 'data_alat.nama_alat', 'data_alat.SN')
            ->orderByDesc('maintenance.id')
            ->get();

        $items = DB::table('data_alat')->select('id', 'nama_alat', 'SN')->get();
        $selectedAlatId = $request->query('alat_id');

        return view('workflow.maintenance', compact('records', 'items', 'selectedAlatId'));
    }

    public function storeMaintenance(Request $request)
    {
        $this->ensureAuth();

        $request->validate([
            'alat_id' => 'required|integer',
            'tgl_maintenance' => 'required|date',
            'jenis_maintenance' => 'required|in:Preventif,Korektif,Kalibrasi,Inspeksi',
            'teknisi' => 'nullable|string|max:100',
            'biaya' => 'nullable|numeric',
            'hasil' => 'nullable|string',
            'tgl_selesai' => 'nullable|date',
        ]);

        DB::table('maintenance')->insert([
            'alat_id' => $request->alat_id,
            'tgl_maintenance' => $request->tgl_maintenance,
            'jenis_maintenance' => $request->jenis_maintenance,
            'teknisi' => $request->teknisi,
            'biaya' => $request->biaya,
            'hasil' => $request->hasil,
            'tgl_selesai' => $request->tgl_selesai,
        ]);

        return redirect()->route('workflow.maintenance')->with('success', 'Maintenance berhasil ditambahkan.');
    }

    public function updateMaintenance(Request $request, $id)
    {
        $this->ensureAuth();

        $request->validate([
            'alat_id' => 'required|integer',
            'tgl_maintenance' => 'required|date',
            'jenis_maintenance' => 'required|in:Preventif,Korektif,Kalibrasi,Inspeksi',
            'teknisi' => 'nullable|string|max:100',
            'biaya' => 'nullable|numeric',
            'hasil' => 'nullable|string',
            'tgl_selesai' => 'nullable|date',
        ]);

        DB::table('maintenance')->where('id', $id)->update([
            'alat_id' => $request->alat_id,
            'tgl_maintenance' => $request->tgl_maintenance,
            'jenis_maintenance' => $request->jenis_maintenance,
            'teknisi' => $request->teknisi,
            'biaya' => $request->biaya,
            'hasil' => $request->hasil,
            'tgl_selesai' => $request->tgl_selesai,
        ]);

        return redirect()->route('workflow.maintenance')->with('success', 'Maintenance berhasil diperbarui.');
    }

    public function destroyMaintenance($id)
    {
        $this->ensureAuth();

        DB::table('maintenance')->where('id', $id)->delete();

        return redirect()->route('workflow.maintenance')->with('success', 'Maintenance berhasil dihapus.');
    }
}
