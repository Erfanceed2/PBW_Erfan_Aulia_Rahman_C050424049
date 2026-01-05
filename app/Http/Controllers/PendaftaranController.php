<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use App\Models\Peserta;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function create($seminarId)
    {
        $seminar = Seminar::findOrFail($seminarId);
        $pesertas = Peserta::all();
        return view('pendaftaran.create', compact('seminar', 'pesertas'));
    }

    public function store(Request $request, $seminarId)
    {
        $seminar = Seminar::findOrFail($seminarId);

        $data = $request->validate([
            'ID_PESERTA' => 'required|exists:PESERTA,ID_PESERTA',
        ]);

        $exists = Pendaftaran::where('ID_SEMINAR', $seminarId)
            ->where('ID_PESERTA', $data['ID_PESERTA'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Peserta sudah terdaftar di seminar ini');
        }

        Pendaftaran::create([
            'ID_SEMINAR' => $seminarId,
            'ID_PESERTA' => $data['ID_PESERTA'],
        ]);

        return redirect()->route('seminars.show', $seminarId)->with('success', 'Peserta berhasil didaftarkan');
    }

    public function destroy($seminarId, $pesertaId)
    {
        Pendaftaran::where('ID_SEMINAR', $seminarId)
            ->where('ID_PESERTA', $pesertaId)
            ->delete();

        return redirect()->route('seminars.show', $seminarId)->with('success', 'Peserta berhasil dihapus dari seminar');
    }
}
