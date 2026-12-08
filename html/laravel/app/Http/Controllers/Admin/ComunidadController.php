<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comunidad;
use App\Models\EmpresaGestora;
use App\Models\Zona;
use Illuminate\Http\Request;

//CRUD de comunidades de vecinos. Cada comunidad pertenece a una empresa gestora
//y está en una zona; sus incidencias generan comisión para la gestora al finalizar
class ComunidadController extends Controller{

    //GET /admin/comunidades
    public function index() {
        
        $comunidades = Comunidad::with(['empresaGestora', 'zona'])
            ->withCount('incidencias')
            ->orderBy('nombre')
            ->get();

        return view('admin.comunidades.index', compact('comunidades'));
    }

    //GET /admin/comunidades/create
    public function create() {
        return view('admin.comunidades.create', $this->datosFormulario() + ['comunidad' => new Comunidad()]);
    }

    //POST /admin/comunidades
    public function store(Request $request) {
        Comunidad::create($this->validar($request));

        return redirect()->route('admin.comunidades.index') ->with('success', 'Comunidad creada correctamente.');
    }

    //GET /admin/comunidades/{comunidad}/edit
    public function edit(Comunidad $comunidad) {
        return view('admin.comunidades.edit', $this->datosFormulario() + ['comunidad' => $comunidad]);
    }

    //PUT /admin/comunidades/{comunidad}
    public function update(Request $request, Comunidad $comunidad) {
        $comunidad->update($this->validar($request));

        return redirect()->route('admin.comunidades.index')->with('success', 'Comunidad actualizada correctamente.');
    }

    //DELETE /admin/comunidades/{comunidad}
    public function destroy(Comunidad $comunidad) {
        if ($comunidad->incidencias()->exists()) {
            return back()->with('error', "No se puede eliminar <<{$comunidad->nombre}>>: tiene incidencias.");
        }

        $comunidad->delete();

        return redirect()->route('admin.comunidades.index')->with('success', 'Comunidad eliminada correctamente.');
    }

    //Listas para los desplegables del formulario
    private function datosFormulario(): array {
        return [
            'gestoras' => EmpresaGestora::orderBy('nombre_empresa')->get(),
            'zonas' => Zona::orderBy('nombre')->get(),
        ];
    }

    private function validar(Request $request): array {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'direccion' => ['required', 'string', 'max:255'],
            'empresa_gestora_id' => ['required', 'exists:empresas_gestoras,id'],
            'zona_id' => ['required', 'exists:zonas,id'],
        ],  [
            'nombre.required' => 'El nombre de la comunidad es obligatorio',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres',
            'direccion.required' => 'La dirección es obligatoria',
            'direccion.max' => 'La dirección no puede superar los 255 caracteres',
            'empresa_gestora_id.required' => 'Elige la empresa gestora',
            'empresa_gestora_id.exists' => 'La empresa gestora elegida no existe',
            'zona_id.required' => 'Elige la zona',
            'zona_id.exists' => 'La zona elegida no existe',
        ]);
    }
}