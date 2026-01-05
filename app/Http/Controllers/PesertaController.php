<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index()
    {
        $pesertas = Peserta::paginate(10);
        return view('pesertas.index', compact('pesertas'));
    }

    public function create()
    {
        return view('pesertas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'NAMA_PESERTA' => 'required|string|max:100',
            'EMAIL' => 'required|email|unique:PESERTA,EMAIL|max:100',
            'NO_HP' => 'required|string|max:15',
            'INSTANSI' => 'required|string|max:100',
        ]);

        Peserta::create($data);
        return redirect()->route('pesertas.index')->with('success', 'Peserta berhasil ditambahkan');
    }

    public function show($id)
    {
        $peserta = Peserta::with('seminars')->findOrFail($id);
        return view('pesertas.show', compact('peserta'));
    }

    public function edit($id)
    {
        $peserta = Peserta::findOrFail($id);
        return view('pesertas.edit', compact('peserta'));
    }

    public function update(Request $request, $id)
    {
        $peserta = Peserta::findOrFail($id);

        $data = $request->validate([
            'NAMA_PESERTA' => 'required|string|max:100',
            'EMAIL' => 'required|email|unique:PESERTA,EMAIL,' . $id . ',ID_PESERTA|max:100',
            'NO_HP' => 'required|string|max:15',
            'INSTANSI' => 'required|string|max:100',
        ]);

        $peserta->update($data);
        return redirect()->route('pesertas.show', $peserta->ID_PESERTA)->with('success', 'Peserta berhasil diperbarui');
    }

    public function destroy($id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->delete();
        return redirect()->route('pesertas.index')->with('success', 'Peserta berhasil dihapus');
    }
}
