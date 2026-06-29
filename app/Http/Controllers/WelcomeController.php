<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\User;
use App\Models\Agenda;

class WelcomeController extends Controller
{
    public function index()
    {
        $totalSantri = Santri::where('status', 'aktif')->count();
        $totalPengurus = User::count();
        $totalKelas = Santri::where('status', 'aktif')->distinct('kelas')->count('kelas');
        $agendas = Agenda::latest()->get();

        return view('welcome', compact('totalSantri', 'totalPengurus', 'totalKelas', 'agendas'));
    }
}
