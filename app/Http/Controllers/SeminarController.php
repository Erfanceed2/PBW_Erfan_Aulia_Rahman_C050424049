<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use Illuminate\Http\Request;

class SeminarController extends Controller
{
    public function index()
    {
        $seminars = Seminar::orderBy('TANGGAL', 'desc')->paginate(10);
        return view('seminars.index', compact('seminars'));
    }

    public function create()
    {
        return view('seminars.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'JUDUL_SEMINAR' => 'required|string|max:150',
            'TEMA' => 'required|string|max:100',
            'TANGGAL' => 'required|date',
            'LOKASI' => 'required|string|max:150',
        ]);

        Seminar::create($data);
        return redirect()->route('seminars.index')->with('success', 'Seminar berhasil dibuat');
    }

    public function show($id)
    {
        $seminar = Seminar::with(['pembicara','tiket','peserta'])->findOrFail($id);
        return view('seminars.show', compact('seminar'));
    }

    public function destroy($id)
    {
        $seminar = Seminar::findOrFail($id);
        $seminar->delete();
        return redirect()->route('seminars.index')->with('success', 'Seminar berhasil dihapus');
    }
}
