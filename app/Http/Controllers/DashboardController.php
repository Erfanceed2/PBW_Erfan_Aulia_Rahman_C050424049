<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use App\Models\Peserta;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSeminars = Seminar::count();
        $totalPesertas = Peserta::count();
        $totalPendaftaran = Pendaftaran::count();

        $seminarsAkanDatang = Seminar::with(['pembicara', 'tiket', 'peserta'])
            ->where('TANGGAL', '>=', now()->toDateString())
            ->orderBy('TANGGAL', 'asc')
            ->limit(5)
            ->get();

        $pesertasTerbaru = Peserta::orderBy('ID_PESERTA', 'desc')
            ->limit(5)
            ->get();


        $seminarTerbanyakPeserta = Seminar::with(['pembicara', 'tiket', 'peserta'])
            ->withCount('peserta')
            ->orderBy('peserta_count', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalSeminars',
            'totalPesertas',
            'totalPendaftaran',
            'seminarsAkanDatang',
            'pesertasTerbaru',
            'seminarTerbanyakPeserta'
        ));
    }
}
