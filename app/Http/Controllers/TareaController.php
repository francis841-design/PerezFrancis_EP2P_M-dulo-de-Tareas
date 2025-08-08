<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        // Obtener tareas desde la sesión o un arreglo vacío
        $tareas = session('tareas', []);
        return view('tareas.index', compact('tareas'));
    }

    public function create()
    {
        return view('tareas.create');
    }

    public function store(Request $request)
    {
        // Validar datos del formulario
        $request->validate([
            'titulo' => 'required',
            'estado' => 'required',
        ]);

        // Obtener tareas anteriores de la sesión
        $tareas = session('tareas', []);

        // Nueva tarea
        $nuevaTarea = [
            'titulo' => $request->input('titulo'),
            'estado' => $request->input('estado'),
        ];

        // Agregar nueva tarea
        $tareas[] = $nuevaTarea;

        // Guardar en sesión
        session(['tareas' => $tareas]);

        // Redirigir con mensaje
        return redirect()->route('tareas.index')->with('success', 'Tarea registrada correctamente.');
    }
}
