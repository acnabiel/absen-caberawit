<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Santri;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        
        $attendances = Attendance::with('santri')
            ->where('tanggal', $tanggal)
            ->get();
            
        return view('attendances.index', compact('attendances', 'tanggal'));
    }

    public function create(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        
        $santris = Santri::where('status', 'aktif')->orderBy('nama')->get();
        
        $existingAttendances = Attendance::where('tanggal', $tanggal)->get()->keyBy('santri_id');
        
        return view('attendances.create', compact('santris', 'tanggal', 'existingAttendances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'attendances' => 'required|array',
        ]);

        $tanggal = $request->tanggal;

        foreach ($request->attendances as $santriId => $data) {
            Attendance::updateOrCreate(
                [
                    'santri_id' => $santriId,
                    'tanggal' => $tanggal,
                ],
                [
                    'status' => $data['status'] ?? 'hadir',
                    'keterangan' => $data['keterangan'] ?? null,
                ]
            );
        }

        return redirect()->route('attendances.index', ['tanggal' => $tanggal])
                         ->with('success', 'Data absensi berhasil disimpan.');
    }
}
