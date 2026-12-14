<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraan = Kendaraan::all();
        return view('kendaraan.index', compact('kendaraan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_plat' => 'required|string|max:20|unique:kendaraan,nomor_plat',
            'merk' => 'required|string|max:50',
            'tahun_pembuatan' => 'required|integer|min:1900|max:2099',
            'tipe_transmisi' => 'required|string|in:Manual,Otomatis',
        ]);

        Kendaraan::create($request->all());

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_plat' => 'required|string|max:20|unique:kendaraan,nomor_plat,' . $id,
            'merk' => 'required|string|max:50',
            'tahun_pembuatan' => 'required|integer|min:1900|max:2099',
            'tipe_transmisi' => 'required|string|in:Manual,Otomatis',
        ]);

        $kendaraan = Kendaraan::findOrFail($id);
        $kendaraan->update($request->all());

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Aksi ditolak. Petugas tidak memiliki hak akses untuk menghapus data.');
        }

        $kendaraan = Kendaraan::findOrFail($id);
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }
}