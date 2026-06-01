<?php
namespace App\Http\Controllers;
use App\Models\Proyecto;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    // Muestra la lista de todos los proyectos
    public function index() {
        // with('usuario') carga el usuario dueño del proyecto rápido
        $proyectos = Proyecto::with('usuario')->get();
        return view('proyectos.index', compact('proyectos'));
    }

    // Muestra el detalle de un proyecto con sus tareas
    public function show($id) {
        // findOrFail busca por id, si no existe tira error automático
        $proyecto = Proyecto::with(['tareas.usuario'])->findOrFail($id);
        return view('proyectos.show', compact('proyecto'));
    }
}