<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use App\Models\Seminar;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function create($seminarId)
    {
        $seminar = Seminar::findOrFail($seminarId);
        return view('tikets.create', compact('seminar'));
    }

    public function store(Request $request, $seminarId)
    {
        $seminar = Seminar::findOrFail($seminarId);

        $data = $request->validate([
            'JENIS_TIKET' => 'required|string|max:50',
            'HARGA' => 'required|numeric|min:0',
            'FASILITAS' => 'required|string',
        ]);

        $data['ID_SEMINAR'] = $seminarId;
        Tiket::create($data);

        return redirect()->route('seminars.show', $seminarId)->with('success', 'Tiket berhasil ditambahkan');
    }

    public function edit($seminarId, $tiketId)
    {
        $seminar = Seminar::findOrFail($seminarId);
        $tiket = Tiket::findOrFail($tiketId);
        return view('tikets.edit', compact('seminar', 'tiket'));
    }

    public function update(Request $request, $seminarId, $tiketId)
    {
        $seminar = Seminar::findOrFail($seminarId);
        $tiket = Tiket::findOrFail($tiketId);

        $data = $request->validate([
            'JENIS_TIKET' => 'required|string|max:50',
            'HARGA' => 'required|numeric|min:0',
            'FASILITAS' => 'required|string',
        ]);

        $tiket->update($data);

        return redirect()->route('seminars.show', $seminarId)->with('success', 'Tiket berhasil diperbarui');
    }

    public function destroy($seminarId, $tiketId)
    {
        $tiket = Tiket::findOrFail($tiketId);
        $tiket->delete();

        return redirect()->route('seminars.show', $seminarId)->with('success', 'Tiket berhasil dihapus');
    }
}
