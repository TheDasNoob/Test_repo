<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    protected function ensureAuth()
    {
        if (! session('auth_user')) {
            abort(403);
        }
    }

    public function index()
    {
        $this->ensureAuth();

        $users = DB::table('user')->orderByDesc('id')->get();

        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $this->ensureAuth();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:100|unique:user,email',
            'password' => 'required|string|min:4',
            'role' => 'required|string|max:50',
            'departemen' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
        ]);

        DB::table('user')->insert([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'departemen' => $request->departemen,
            'no_telp' => $request->no_telp,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->ensureAuth();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:100|unique:user,email,' . $id,
            'password' => 'nullable|string|min:4',
            'role' => 'required|string|max:50',
            'departemen' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
        ]);

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role,
            'departemen' => $request->departemen,
            'no_telp' => $request->no_telp,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        DB::table('user')->where('id', $id)->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->ensureAuth();

        DB::table('user')->where('id', $id)->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
