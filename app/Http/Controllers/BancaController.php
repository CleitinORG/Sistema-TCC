<?php

namespace App\Http\Controllers;

use App\Models\Banca;
use Illuminate\Http\Request;

class BancaController extends Controller
{
    public function index()
    {
        $bancas = Banca::all();
        return view('banca.index', compact('bancas'));
    }

    public function create()
    {
        return view('banca.create');
    }

    public function store(Request $request)
    {
        Banca::create($request->all());

        return redirect()->route('banca.index');
    }

    public function show($id)
    {
        $banca = Banca::findOrFail($id);
        return view('banca.show', compact('banca'));
    }

    public function edit($id)
    {
        $banca = Banca::findOrFail($id);
        return view('banca.edit', compact('banca'));
    }

    public function update(Request $request, $id)
    {
        $banca = Banca::findOrFail($id);
        $banca->update($request->all());

        return redirect()->route('banca.index');
    }

    public function destroy($id)
    {
        Banca::destroy($id);
        return redirect()->route('banca.index');
    }
}