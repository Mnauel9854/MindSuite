<?php

namespace App\Http\Controllers;
use App\Models\Autoevaluacion;
use Illuminate\Http\Request;

class AutoevaluacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $autoevaluaciones = Autoevaluacion::with('usuario')->get();
    return view('autoevaluaciones.index', compact('autoevaluaciones'));
}

public function create()
{
    return view('autoevaluaciones.create');
}

public function store(Request $request)
{
    Autoevaluacion::create($request->all());
    return redirect()->route('autoevaluaciones.index');
}

public function edit(Autoevaluacion $autoevaluacion)
{
    return view('autoevaluaciones.edit', compact('autoevaluacion'));
}

public function update(Request $request, Autoevaluacion $autoevaluacion)
{
    $autoevaluacion->update($request->all());
    return redirect()->route('autoevaluaciones.index')->with('success', 'Autoevaluación actualizada');
}


public function destroy(Autoevaluacion $autoevaluacion)
{
    $autoevaluacion->delete();
    return redirect()->route('autoevaluaciones.index');
}
public function show($id)
{
    $autoevaluacion = Autoevaluacion::findOrFail($id);
    return view('autoevaluaciones.show', compact('autoevaluacion'));
}



}
