<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\KelasMapel;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Admin melihat seluruh ploting kurikulum beserta kelas, mapel dan guru.
        if ($user->isAdmin()) {
            $plotings = KelasMapel::with(['kelas.siswa', 'mapel', 'guru'])->get();

            return view('dashboard', compact('plotings'));
        }

        // Guru hanya melihat ploting miliknya sendiri.
        if ($user->isGuru()) {
            $guruInfo = Guru::where('user_id', $user->id)->first();

            $selected_ploting = null;
            $students = collect();
            $myPlotings = collect();

            if ($guruInfo) {
                $myPlotings = KelasMapel::where('guru_id', $guruInfo->id)
                    ->with(['kelas.siswa', 'mapel'])
                    ->get();

                if ($request->filled('view_siswa_from_ploting')) {
                    $selected_ploting = $request->get('view_siswa_from_ploting');
                    $currentPlot = KelasMapel::find($selected_ploting);

                    // Ploting hanya boleh dibuka oleh guru yang mengampu.
                    if ($currentPlot && $currentPlot->guru_id == $guruInfo->id) {
                        $students = Siswa::where('kelas_id', $currentPlot->kelas_id)->get();
                    } else {
                        $selected_ploting = null;
                    }
                }
            }

            return view('dashboard', compact('myPlotings', 'guruInfo', 'students', 'selected_ploting'));
        }

        abort(403);
    }
}
