<?php

namespace App\Http\Controllers;

use App\Estudiante;
use App\Http\Requests\RequestEstudiante;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::all();
        return view('estudiantes.index', compact('estudiantes'));
    }

    public function create()
    {
        return view('estudiantes.create');
    }

    public function store(RequestEstudiante $request)
    {
        $data = $request->all();
        $data['estado'] = $request->has('estado') ? $request->estado : true;
        
        Estudiante::create($data);
        
        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante creado exitosamente');
    }
}