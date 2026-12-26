<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\KelasMapel;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class KelasMapelController extends Controller
{
    public function index()
    {
        $plotings = KelasMapel::with(['kelas', 'mapel', 'guru'])
            ->orderBy('kelas_id')
            ->orderBy('mapel_id')
            ->get();

        return view('kelas_mapel.index', compact('plotings'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mapels = MataPelajaran::orderBy('nama_mapel')->get();
        $gurus = Guru::orderBy('nama_guru')->get();

        return view('kelas_mapel.create', compact('kelas', 'mapels', 'gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mapel_id' => ['required', 'exists:mata_pelajaran,id'],
            'guru_id' => ['required', 'exists:guru,id'],
        ]);

        // Satu mata pelajaran hanya diploting sekali per kelas.
        $sudahAda = KelasMapel::where('kelas_id', $request->kelas_id)
            ->where('mapel_id', $request->mapel_id)
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'mapel_id' => 'Mata pelajaran tersebut sudah diploting untuk kelas ini.',
            ]);
        }

        KelasMapel::create([
            'kelas_id' => $request->kelas_id,
            'mapel_id' => $request->mapel_id,
            'guru_id' => $request->guru_id,
        ]);

        return redirect()->route('kelas-mapel.index')
            ->with('success', 'Ploting guru dan mata pelajaran berhasil disimpan.');
    }

    public function destroy(string $id)
    {
        $ploting = KelasMapel::findOrFail($id);
        $ploting->delete();

        return redirect()->route('kelas-mapel.index')
            ->with('success', 'Ploting berhasil dihapus.');
    }
}
