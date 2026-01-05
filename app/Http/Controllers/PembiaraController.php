<?php

namespace App\Http\Controllers;

use App\Models\Pembicara;
use App\Models\Seminar;
use Illuminate\Http\Request;

class PembiaraController extends Controller
{
    public function index()
    {
        $pembicaras = Pembicara::with('seminar')->paginate(10);
        return view('pembicaras.index', compact('pembicaras'));
    }

    public function create($seminarId)
    {
        $seminar = Seminar::findOrFail($seminarId);
        return view('pembicaras.create', compact('seminar'));
    }

    public function createStandalone()
    {
        $seminars = Seminar::all();
        return view('pembicaras.create-standalone', compact('seminars'));
    }

    public function store(Request $request, $seminarId)
    {
        $seminar = Seminar::findOrFail($seminarId);

        $data = $request->validate([
            'NAMA_PEMBICARA' => 'required|string|max:100',
            'KEAHLIAN' => 'required|string|max:100',
            'INSTITUSI' => 'required|string|max:100',
        ]);

        $data['ID_SEMINAR'] = $seminarId;
        Pembicara::create($data);

        return redirect()->route('seminars.show', $seminarId)->with('success', 'Pembicara berhasil ditambahkan');
    }

    public function storeStandalone(Request $request)
    {
        $data = $request->validate([
            'NAMA_PEMBICARA' => 'required|string|max:100',
            'KEAHLIAN' => 'required|string|max:100',
            'INSTITUSI' => 'required|string|max:100',
            'ID_SEMINAR' => 'required|exists:SEMINAR,ID_SEMINAR',
        ]);

        Pembicara::create($data);

        return redirect()->route('pembicaras.index')->with('success', 'Pembicara berhasil ditambahkan');
    }

    public function edit($seminarId, $pembiaraId)
    {
        $seminar = Seminar::findOrFail($seminarId);
        $pembicara = Pembicara::findOrFail($pembiaraId);
        return view('pembicaras.edit', compact('seminar', 'pembicara'));
    }

    public function update(Request $request, $seminarId, $pembiaraId)
    {
        $seminar = Seminar::findOrFail($seminarId);
        $pembicara = Pembicara::findOrFail($pembiaraId);

        $data = $request->validate([
            'NAMA_PEMBICARA' => 'required|string|max:100',
            'KEAHLIAN' => 'required|string|max:100',
            'INSTITUSI' => 'required|string|max:100',
        ]);

        $pembicara->update($data);

        return redirect()->route('seminars.show', $seminarId)->with('success', 'Pembicara berhasil diperbarui');
    }

    public function destroy($seminarId, $pembiaraId)
    {
        $pembicara = Pembicara::findOrFail($pembiaraId);
        $pembicara->delete();

        return redirect()->route('seminars.show', $seminarId)->with('success', 'Pembicara berhasil dihapus');
    }
}
