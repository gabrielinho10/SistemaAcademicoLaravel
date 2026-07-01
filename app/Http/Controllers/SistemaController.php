<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Profesor;
use Illuminate\Http\Request;

class SistemaController extends Controller
{
    // Página principal
    public function inicio()
    {
        return view('inicio');
    }

    // ==========================
    // ESTUDIANTES
    // ==========================

    public function estudiantes()
    {
        $estudiantes = Estudiante::all();

        return view('estudiantes', compact('estudiantes'));
    }

    public function crearEstudiante()
    {
        return view('crear_estudiante');
    }

    public function guardarEstudiante(Request $request)
    {
        Estudiante::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo,
            'programa' => $request->programa,
        ]);

        return redirect('/estudiantes');
    }

    public function editarEstudiante($id)
    {
        $estudiante = Estudiante::findOrFail($id);

        return view('editar_estudiante', compact('estudiante'));
    }

    public function actualizarEstudiante(Request $request, $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $estudiante->update([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo,
            'programa' => $request->programa,
        ]);

        return redirect('/estudiantes');
    }

    public function eliminarEstudiante($id)
    {
        Estudiante::findOrFail($id)->delete();

        return redirect('/estudiantes');
    }

    // ==========================
    // PROFESORES
    // ==========================

    public function profesores()
    {
        $profesores = Profesor::all();

        return view('profesores', compact('profesores'));
    }

    public function crearProfesor()
    {
        return view('crear_profesor');
    }

    public function guardarProfesor(Request $request)
    {
        Profesor::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo,
        ]);

        return redirect('/profesores');
    }

    public function editarProfesor($id)
    {
        $profesor = Profesor::findOrFail($id);

        return view('editar_profesor', compact('profesor'));
    }

    public function actualizarProfesor(Request $request, $id)
    {
        $profesor = Profesor::findOrFail($id);

        $profesor->update([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo,
        ]);

        return redirect('/profesores');
    }

    public function eliminarProfesor($id)
    {
        Profesor::findOrFail($id)->delete();

        return redirect('/profesores');
    }

    // ==========================
    // MATERIAS
    // ==========================

    public function materias()
    {
        $materias = Materia::all();

        return view('materias', compact('materias'));
    }

    public function crearMateria()
    {
        return view('crear_materia');
    }

    public function guardarMateria(Request $request)
    {
        Materia::create([
            'nombre' => $request->nombre,
            'creditos' => $request->creditos,
        ]);

        return redirect('/materias');
    }

    public function editarMateria($id)
    {
        $materia = Materia::findOrFail($id);

        return view('editar_materia', compact('materia'));
    }

    public function actualizarMateria(Request $request, $id)
    {
        $materia = Materia::findOrFail($id);

        $materia->update([
            'nombre' => $request->nombre,
            'creditos' => $request->creditos,
        ]);

        return redirect('/materias');
    }

    public function eliminarMateria($id)
    {
        Materia::findOrFail($id)->delete();

        return redirect('/materias');
    }
}
