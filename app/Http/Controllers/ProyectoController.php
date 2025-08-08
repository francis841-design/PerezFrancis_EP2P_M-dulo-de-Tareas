<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    private $proyectos = [];

    public function index()
    {
        // Simulamos datos con un arreglo estático
        $proyectos = session('proyectos', []);
        return view('proyectos.index', compact('proyectos'));
    }

    public function create()
    {
        return view('proyectos.create');
    }

    public function store(Request $request)
    {
        $nuevoProyecto = $request->input('nombre');

        $proyectos = session('proyectos', []);
        $proyectos[] = $nuevoProyecto;

        session(['proyectos' => $proyectos]);

        return redirect()->route('proyectos.index');
    }
}
