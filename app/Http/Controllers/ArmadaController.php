<?php

namespace App\Http\Controllers;

use App\Models\armada;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ArmadaController extends Controller
{
    /**
     * Menampilkan daftar armada beserta fitur pencarian dan filter status.
     */
    public function index(Request $request)
    {
        $query = armada::query();

        // Fitur Filter berdasarkan Status (tersedia / tidak tersedia)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Fitur Pencarian berdasarkan Nama/Model Mobil atau Plat Nomor
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_mobil', 'like', "%{$search}%")
                  ->orWhere('plat_nomor', 'like', "%{$search}%")
                  ->orWhere('nomor_lambung', 'like', "%{$search}%");
            });
        }

        $armadas = $query->latest()->paginate(10)->withQueryString();
        return view('armada.index', compact('armadas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tidak digunakan karena menggunakan Modal Bootstrap
    }

    /**
     * Menyimpan data armada baru ke database menggunakan DB Transaction.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Form
        $validated = $request->validate([
            'jenis_mobil'   => 'required|string|max:255',
            'plat_nomor'    => 'required|string|max:20|unique:armadas,plat_nomor',
            'nomor_lambung' => 'required|string|max:50|unique:armadas,nomor_lambung',
            'kapasitas'     => 'required|integer|min:1',
            'status'        => 'required|in:tersedia,tidak tersedia',
        ], [
            'plat_nomor'    => 'Plat nomor ini sudah terdaftar di sistem.',
            'nomor_lambung' => 'Nomor lambung ini sudah digunakan.',
        ]);

        // 2. Mulai Database Transaction
        DB::beginTransaction();
        try {
            // Pemetaan (mapping) dari input form ke kolom database
            armada::create([
                'nama_mobil'          => $validated['jenis_mobil'],
                'plat_nomor'          => strtoupper($validated['plat_nomor']), // Otomatis huruf besar
                'nomor_lambung'       => $validated['nomor_lambung'],
                'kapasitas_penumpang' => $validated['kapasitas'],
                'status'              => $validated['status'],
            ]);

            // Jika berhasil, commit perubahan ke database
            DB::commit();

            return redirect()->route('armada.index')->with('success', 'Data armada baru berhasil ditambahkan!');

        } catch (\Exception $e) {
            // Jika terjadi error, batalkan semua perubahan DB
            DB::rollBack();
            
            // Catat error ke file log Laravel (storage/logs/laravel.log)
            Log::error('Error Store Armada: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Gagal menambahkan data armada. Terjadi kesalahan pada sistem.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(armada $armada)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(armada $armada)
    {
        // Tidak digunakan karena menggunakan Modal Bootstrap
    }

    /**
     * Memperbarui data armada menggunakan DB Transaction.
     */
    public function update(Request $request, armada $armada)
    {
        // 1. Validasi Input (Abaikan unique rule untuk ID armada yang sedang diedit)
        $validated = $request->validate([
            'jenis_mobil'   => 'required|string|max:255',
            'plat_nomor'    => 'required|string|max:20|unique:armadas,plat_nomor,' . $armada->id,
            'nomor_lambung' => 'required|string|max:50|unique:armadas,nomor_lambung,' . $armada->id,
            'kapasitas'     => 'required|integer|min:1',
            'status'        => 'required|in:tersedia,tidak tersedia',
        ], [
            'plat_nomor.unique'    => 'Plat nomor ini sudah terdaftar pada kendaraan lain.',
            'nomor_lambung.unique' => 'Nomor lambung ini sudah digunakan pada kendaraan lain.',
        ]);

        // 2. Mulai Database Transaction
        DB::beginTransaction();
        try {
            $armada->update([
                'nama_mobil'          => $validated['jenis_mobil'],
                'plat_nomor'          => strtoupper($validated['plat_nomor']),
                'nomor_lambung'       => $validated['nomor_lambung'],
                'kapasitas_penumpang' => $validated['kapasitas'],
                'status'              => $validated['status'],
            ]);

            DB::commit();

            return redirect()->route('armada.index')->with('success', 'Data armada berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error Update Armada ID ' . $armada->id . ': ' . $e->getMessage());

            return back()->withInput()->with('error', 'Gagal memperbarui data armada.');
        }
    }

    /**
     * Menghapus data armada dari database menggunakan DB Transaction.
     */
    public function destroy(armada $armada)
    {
        DB::beginTransaction();
        try {
            $armada->delete();

            DB::commit();

            return redirect()->route('armada.index')->with('success', 'Data armada berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error Delete Armada ID ' . $armada->id . ': ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus data armada. Kendaraan ini mungkin sedang terikat dengan data reservasi.');
        }
    }
}