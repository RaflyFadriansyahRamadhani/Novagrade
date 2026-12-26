<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaPublicController extends Controller
{
    public function index()
    {
        return view('cari_siswa.index');
    }

    public function cari(Request $request)
    {
        $request->validate([
            'nis' => ['required', 'string'],
        ]);

        // Hanya nilai yang sudah divalidasi guru/admin yang tampil ke siswa.
        $siswa = Siswa::where('nis', $request->nis)
            ->with([
                'kelas',
                'nilai' => fn ($query) => $query->where('is_validated', true),
                'nilai.kelasMapel.mapel',
            ])
            ->first();

        if (! $siswa) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data siswa dengan NIS tersebut tidak ditemukan.');
        }

        return view('cari_siswa.index', compact('siswa'));
    }
}
