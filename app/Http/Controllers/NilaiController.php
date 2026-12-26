<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\KelasMapel;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $nilaisRaw = Nilai::with(['siswa', 'kelasMapel.mapel', 'kelasMapel.kelas'])->get();
        } elseif ($user->isGuru()) {
            $guru = Guru::where('user_id', $user->id)->first();

            if (! $guru) {
                return view('nilai.index', ['groupedNilais' => collect()]);
            }

            $nilaisRaw = Nilai::with(['siswa', 'kelasMapel.mapel', 'kelasMapel.kelas'])
                ->whereHas('kelasMapel', fn ($query) => $query->where('guru_id', $guru->id))
                ->get();
        } else {
            abort(403);
        }

        // Dikelompokkan per nama kelas, lalu per nama mata pelajaran.
        $groupedNilais = $nilaisRaw->groupBy([
            fn ($item) => $item->kelasMapel->kelas->nama_kelas ?? 'Tanpa Kelas',
            fn ($item) => $item->kelasMapel->mapel->nama_mapel ?? 'Tanpa Mata Pelajaran',
        ]);

        return view('nilai.index', compact('groupedNilais'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $selected_kelas = $request->get('kelas_id');
        $selected_mapel = $request->get('mapel_id');
        $siswas = collect();

        if ($user->isAdmin()) {
            $kelas = Kelas::orderBy('nama_kelas')->get();
            $mapels = MataPelajaran::orderBy('nama_mapel')->get();
        } elseif ($user->isGuru()) {
            $guru = Guru::where('user_id', $user->id)->first();

            if (! $guru) {
                return view('nilai.create', [
                    'kelas' => collect(),
                    'mapels' => collect(),
                    'siswas' => collect(),
                    'selected_kelas' => $selected_kelas,
                    'selected_mapel' => $selected_mapel,
                ]);
            }

            // Guru hanya boleh memilih kelas dan mapel yang diampu.
            $plotings = KelasMapel::where('guru_id', $guru->id)->get();

            $kelas = Kelas::whereIn('id', $plotings->pluck('kelas_id')->unique())
                ->orderBy('nama_kelas')
                ->get();
            $mapels = MataPelajaran::whereIn('id', $plotings->pluck('mapel_id')->unique())
                ->orderBy('nama_mapel')
                ->get();
        } else {
            abort(403);
        }

        if ($selected_kelas) {
            $siswas = Siswa::where('kelas_id', $selected_kelas)->orderBy('nama_siswa')->get();
        }

        return view('nilai.create', compact('kelas', 'mapels', 'siswas', 'selected_kelas', 'selected_mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mapel_id' => ['required', 'exists:mata_pelajaran,id'],
            'nilai_data' => ['required', 'array'],
            'nilai_data.*.nilai_tugas' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_data.*.nilai_uts' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_data.*.nilai_uas' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $kelasMapel = KelasMapel::where('kelas_id', $request->kelas_id)
            ->where('mapel_id', $request->mapel_id)
            ->first();

        if (! $kelasMapel) {
            return back()->withErrors([
                'mapel_id' => 'Kombinasi kelas dan mata pelajaran ini belum diploting.',
            ]);
        }

        foreach ($request->nilai_data as $siswa_id => $komponen) {
            // nilai_akhir dan status dihitung otomatis oleh model.
            Nilai::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                    'kelas_mapel_id' => $kelasMapel->id,
                ],
                [
                    'nilai_tugas' => $komponen['nilai_tugas'],
                    'nilai_uts' => $komponen['nilai_uts'],
                    'nilai_uas' => $komponen['nilai_uas'],
                    'is_validated' => false,
                ]
            );
        }

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai kelas berhasil disimpan.');
    }

    public function validasi(string $id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->update(['is_validated' => true]);

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai siswa berhasil divalidasi.');
    }

    public function destroy(string $id)
    {
        $user = Auth::user();

        if (! $user || ! in_array($user->role, ['admin', 'guru'], true)) {
            abort(403, 'Anda tidak berhak menghapus data nilai.');
        }

        Nilai::findOrFail($id)->delete();

        return redirect()->back()
            ->with('success', 'Data nilai berhasil dihapus oleh '.ucfirst($user->role).'.');
    }
}
