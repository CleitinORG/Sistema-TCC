<?php

namespace App\Http\Controllers;

use App\Models\Tcc;
use App\Models\Banca;
use Illuminate\Http\Request;

class TccController extends Controller
{
    public function index()
    {
        $tccs = Tcc::with('banca')->get();
        return view('tcc.index', compact('tccs'));
    }

    public function create()
    {
        $bancas = Banca::all();
        return view('tcc.create', compact('bancas'));
    }

    public function store(Request $request)
    {
        $dados = $request->all();

        // salvar PDF no banco
        if ($request->hasFile('arquivo')) {
            $dados['arquivo'] = file_get_contents($request->file('arquivo'));
        }

        Tcc::create($dados);

        return redirect()->route('tcc.index');
    }

    public function show($id)
    {
        $tcc = Tcc::with('banca')->findOrFail($id);
        return view('tcc.show', compact('tcc'));
    }

    public function edit($id)
    {
        $tcc = Tcc::findOrFail($id);
        $bancas = Banca::all();

        return view('tcc.edit', compact('tcc', 'bancas'));
    }

    public function update(Request $request, $id)
    {
        $tcc = Tcc::findOrFail($id);
        $dados = $request->all();

        if ($request->hasFile('arquivo')) {
            $dados['arquivo'] = file_get_contents($request->file('arquivo'));
        }

        $tcc->update($dados);

        return redirect()->route('tcc.index');
    }

    public function destroy($id)
    {
        Tcc::destroy($id);
        return redirect()->route('tcc.index');
    }

    public function pdf($id)
    {
        $tcc = Tcc::findOrFail($id);

        return response($tcc->arquivo)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="tcc.pdf"');
    }
}