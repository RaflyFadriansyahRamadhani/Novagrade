<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas')->orderBy('nama_siswa')->get();

        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'exists:kelas,id'],
        ]);

        // NIS dibuat otomatis: 119 + tahun berjalan + nomor urut 3 digit.
        $prefix = '119';
        $tahun = date('Y');

        $siswaTerakhir = Siswa::where('nis', 'LIKE', $prefix.$tahun.'%')
            ->orderBy('nis', 'DESC')
            ->first();

        $nomorUrutBaru = $siswaTerakhir
            ? str_pad((int) substr($siswaTerakhir->nis, -3) + 1, 3, '0', STR_PAD_LEFT)
            : '001';

        $nisOtomatis = $prefix.$tahun.$nomorUrutBaru;

        Siswa::create([
            'nis' => $nisOtomatis,
            'nama_siswa' => $request->nama_siswa,
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()->route('siswa.index')
            ->with('success', "Siswa berhasil ditambahkan dengan NIS: {$nisOtomatis}");
    }

    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis' => ['required', 'unique:siswa,nis,'.$siswa->id],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'exists:kelas,id'],
        ]);

        $siswa->update([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diubah.');
    }

    public function destroy(string $id)
    {
        Siswa::findOrFail($id)->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
