<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TecnicoRequest;
use App\Models\Especialidad;
use App\Models\Tecnico;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * CRUD maestro de técnicos
 * Al dar de alta un técnico, el admin también crea un usuario para el mismo, con el rol de técnico.
 * Por esa razón se trabaja con dos tablas dentro de una transacción, para que si falla la creación del usuario, no se cree el técnico y viceversa.
 */
class TecnicoController extends Controller {
    //GET /admin/tecnicos
    public function index() {
        //Se obtienen todos los técnicos con su especialidad y usuario asociado
        $tecnicos = Tecnico::with('especialidad', 'usuario')->withCount([
            'incidencias as incidencias_activas_count' => fn ($consulta) => $consulta->whereIn('estado', ['Asignada', 'En curso']),
        ])
        ->orderBy('nombre_completo')
        ->get();

    return view('admin.tecnicos.index', compact('tecnicos'));
    }

    //GET /admin/tecnicos/create
    public function create() {
        return view('admin.tecnicos.create', [
            'tecnico' => new Tecnico(),
            'especialidades' => Especialidad::orderBy('nombre_especialidad')->get(),
        ]);
    }

    //POST /admin/tecnicos
    public function store(TecnicoRequest $request) {

        $datos = $request->validated();

        DB::transaction(function () use ($datos) {
            //Se crea el usuario asociado al técnico
            $usuario = Usuario::create([
                'nombre' => $datos['nombre_completo'],
                'telefono' => $datos['telefono'] ?? null,
                'email' => $datos['email'],
                'password' => Hash::make($datos['password']),
                'rol' => 'tecnico',
            ]);

            //Se crea el técnico con el id del usuario creado
            $usuario->tecnico()->create([
                'nombre_completo' => $datos['nombre_completo'],
                'especialidad_id' => $datos['especialidad_id'],
                'disponible' => true,
            ]);
        });

        return redirect()->route('admin.tecnicos.index')->with('success', 'Técnico creado correctamente.');
    }

    //GET /admin/tecnicos/{tecnico}/edit

    public function edit(Tecnico $tecnico) {
        $tecnico->load('usuario'); // Cargar la relación 'usuario' para acceder a los datos del usuario asociado

        return view('admin.tecnicos.edit', [
            'tecnico' => $tecnico,
            'especialidades' => Especialidad::orderBy('nombre_especialidad')->get(),
        ]);
    }

    //PUT /admin/tecnicos/{tecnico}

    public function update(TecnicoRequest $request, Tecnico $tecnico) {
        $datos = $request->validated();

        DB::transaction(function () use ($datos, $tecnico) {
           $cambiarUsuario = [
            'nombre' => $datos['nombre_completo'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'] ?? null,
           ];

              if (!empty($datos['password'])) {
                 $cambiarUsuario['password'] = Hash::make($datos['password']);
                }
    
                // Actualizar el usuario asociado al técnico
                $tecnico->usuario()->update($cambiarUsuario);
    
                // Actualizar los datos del técnico
                $tecnico->update([
                 'nombre_completo' => $datos['nombre_completo'],
                 'especialidad_id' => $datos['especialidad_id'],
                ]);
        });

        return redirect()->route('admin.tecnicos.index')->with('success', 'Técnico actualizado correctamente.');
    }

    //DELETE /admin/tecnicos/{tecnico}
    public function destroy(Tecnico $tecnico) {
        if ($tecnico->incidencias()->exists()) {
            return back()->with('error', 'No se puede eliminar el técnico porque tiene incidencias asociadas.');
        }

        $tecnico->usuario->delete();

        return redirect()->route('admin.tecnicos.index')->with('success', 'Técnico eliminado correctamente.');
    }
}