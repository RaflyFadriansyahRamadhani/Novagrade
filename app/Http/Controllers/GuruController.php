<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * NOVAGRADE - GURU CONTROLLER
 */
class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::all();
        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama_guru' => 'required',
            'email' => 'required',
            'password' => 'required'
        ]);

        // buat user dulu
        $user = User::create([
            'name' => $request->nama_guru,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'guru'
        ]);

        // simpan guru
        Guru::create([
            'user_id' => $user->id,
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru
        ]);

        return redirect()->route('guru.index')
            ->with('success', 'Guru berhasil ditambahkan');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $guru->update([
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru
        ]);

        return redirect()->route('guru.index')
            ->with('success', 'Guru berhasil diupdate');
    }

    public function destroy($id)
    {
        Guru::destroy($id);

        return redirect()->route('guru.index')
            ->with('success', 'Guru berhasil dihapus');
    }
}