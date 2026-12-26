<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

/**
 * =====================================
 * NOVAGRADE - MATA PELAJARAN CONTROLLER
 * =====================================
 *
 * CRUD Mata Pelajaran
 *
 */
class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapel = MataPelajaran::all();

        return view(
            'mapel.index',
            compact('mapel')
        );
    }

    public function create()
    {
        return view('mapel.create');
    }

    public function store(Request $request)
    {
        MataPelajaran::create([
            'nama_mapel' => $request->nama_mapel,
            'jurusan' => $request->jurusan
        ]);

        return redirect()
            ->route('mapel.index');
    }

    public function edit(string $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        return view(
            'mapel.edit',
            compact('mapel')
        );
    }

    public function update(Request $request, string $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $mapel->update([
            'nama_mapel' => $request->nama_mapel,
            'jurusan' => $request->jurusan
        ]);

        return redirect()
            ->route('mapel.index');
    }

    public function destroy(string $id)
    {
        MataPelajaran::destroy($id);

        return redirect()
            ->route('mapel.index');
    }
}