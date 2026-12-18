<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Menampilkan daftar akun pengguna
    public function index()
    {
        $users = User::orderBy('id', 'desc')->get();

        return view('users.index', compact('users'));
    }

    // Mengubah role pengguna
    public function update(Request $request, string $id)
    {
        $request->validate([
            'role' => ['required', 'in:admin,petugas,anggota'],
        ]);

        $user = User::findOrFail($id);

        // Admin tidak boleh mengubah role akunnya sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Role akun sendiri tidak dapat diubah.');
        }

        // Mencegah penghapusan hak admin terakhir
        if ($user->role === 'admin' && $request->role !== 'admin') {
            $jumlahAdmin = User::where('role', 'admin')->count();

            if ($jumlahAdmin <= 1) {
                return back()->with('error', 'Admin terakhir tidak dapat diubah rolenya.');
            }
        }

        $user->update([
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Role pengguna berhasil diperbarui.');
    }

    // Menghapus akun pengguna
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Admin tidak boleh menghapus akunnya sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Mencegah penghapusan admin terakhir
        if ($user->role === 'admin') {
            $jumlahAdmin = User::where('role', 'admin')->count();

            if ($jumlahAdmin <= 1) {
                return back()->with('error', 'Admin terakhir tidak dapat dihapus.');
            }
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
