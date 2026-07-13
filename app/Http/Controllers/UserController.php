<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user beserta fitur pencarian dan filter role.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Fitur Filter berdasarkan Role (admin / staff / driver / customer)
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Fitur Pencarian berdasarkan Nama, Email, atau No. Telepon
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Urutkan dari yang terbaru dan buat pagination
        $users = $query->paginate(10)->withQueryString();
        
        return view('user.index', compact('users'));
    }

    /**
     * Menyimpan data user baru ke database menggunakan DB Transaction.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Form
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users,email',
            'password'   => 'required|string|min:8',
            'role'       => 'required|in:admin,sales',
            'status'       => 'required|in:active,inactive',
        ], [
            'email.unique' => 'Alamat email ini sudah terdaftar di sistem.',
            'password.min' => 'Password minimal harus terdiri dari 8 karakter.',
        ]);

        // 2. Mulai Database Transaction
        DB::beginTransaction();
        try {
            User::create([
                'name'       => $validated['name'],
                'email'      => $validated['email'],
                'password'   => Hash::make($validated['password']), 
                'role'       => $validated['role'],
                'status'       => $validated['status'],
            ]);

            DB::commit();

            return redirect()->route('user.index')->with('success', 'Data pengguna baru berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error Store User: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Gagal menambahkan data pengguna. Terjadi kesalahan pada sistem.');
        }
    }

    /**
     * Memperbarui data user menggunakan DB Transaction.
     */
    public function update(Request $request, User $user)
    {
        // 1. Validasi Input (Abaikan aturan unique untuk email akun yang sedang diedit)
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password'   => 'nullable|string|min:8',
            'role'       => 'required|in:admin,sales',
            'status'       => 'required|in:active,inactive',
        ], [
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
            'password.min' => 'Password baru minimal harus terdiri dari 8 karakter.',
        ]);

        // 2. Mulai Database Transaction
        DB::beginTransaction();
        try {
            // Siapkan data yang akan diupdate
            $dataToUpdate = [
                'name'       => $validated['name'],
                'email'      => $validated['email'],
                'role'       => $validated['role'],
                'status'       => $validated['status'],
            ];

            // Jika field password diisi, enkripsi dan masukkan ke array update
            if (!empty($validated['password'])) {
                $dataToUpdate['password'] = Hash::make($validated['password']);
            }

            $user->update($dataToUpdate);

            DB::commit();

            return redirect()->route('user.index')->with('success', 'Data pengguna berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error Update User ID ' . $user->id . ': ' . $e->getMessage());

            return back()->withInput()->with('error', 'Gagal memperbarui data pengguna.');
        }
    }

    /**
     * Menghapus data user dari database menggunakan DB Transaction.
     */
    public function destroy(User $user)
    {
        // Pencegahan ekstra di backend: Mencegah admin menghapus akunnya sendiri
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri saat sedang login.');
        }

        DB::beginTransaction();
        try {
            $user->delete();

            DB::commit();

            return redirect()->route('user.index')->with('success', 'Data pengguna berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error Delete User ID ' . $user->id . ': ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus pengguna. Akun ini mungkin masih terikat dengan riwayat reservasi atau transaksi.');
        }
    }
}