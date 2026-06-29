<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSantri = Santri::where('status', 'aktif')->count();
        $totalPengurus = User::count();
        $totalSantriwan = Santri::where('status', 'aktif')->where('gender', 'santriwan')->count();
        $totalSantriwati = Santri::where('status', 'aktif')->where('gender', 'santriwati')->count();
        $totalKelas = Santri::where('status', 'aktif')->distinct('kelas')->count('kelas');
        
        $today = date('Y-m-d');
        $totalHadir = Attendance::where('tanggal', $today)->where('status', 'hadir')->count();
        $totalSakit = Attendance::where('tanggal', $today)->where('status', 'sakit')->count();
        $totalIzin = Attendance::where('tanggal', $today)->where('status', 'izin')->count();
        $totalAlpa = Attendance::where('tanggal', $today)->where('status', 'alpa')->count();

        return view('dashboard', compact(
            'totalSantri', 'totalPengurus', 'totalSantriwan', 'totalSantriwati', 'totalKelas',
            'totalHadir', 'totalSakit', 'totalIzin', 'totalAlpa', 'today'
        ));
    }

    public function chartData(Request $request)
    {
        $filter = $request->input('filter', 'today');

        switch ($filter) {
            case 'week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            default: // today
                $startDate = Carbon::today();
                $endDate = Carbon::today();
                break;
        }

        $hadir = Attendance::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'hadir')->count();
        $sakit = Attendance::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'sakit')->count();
        $izin = Attendance::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'izin')->count();
        $alpa = Attendance::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'alpa')->count();

        // Daily breakdown for bar chart
        $dailyData = [];
        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $dateStr = $currentDate->format('Y-m-d');
            $dailyData[] = [
                'date' => $currentDate->translatedFormat('d M'),
                'hadir' => Attendance::where('tanggal', $dateStr)->where('status', 'hadir')->count(),
                'sakit' => Attendance::where('tanggal', $dateStr)->where('status', 'sakit')->count(),
                'izin' => Attendance::where('tanggal', $dateStr)->where('status', 'izin')->count(),
                'alpa' => Attendance::where('tanggal', $dateStr)->where('status', 'alpa')->count(),
            ];
            $currentDate->addDay();
        }

        $total = $hadir + $sakit + $izin + $alpa;

        return response()->json([
            'summary' => [
                'hadir' => $hadir,
                'sakit' => $sakit,
                'izin' => $izin,
                'alpa' => $alpa,
                'total' => $total,
                'persentase_hadir' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0,
            ],
            'daily' => $dailyData,
            'period' => [
                'start' => $startDate->translatedFormat('d F Y'),
                'end' => $endDate->translatedFormat('d F Y'),
            ],
        ]);
    }
}
