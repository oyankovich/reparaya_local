<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EspecialidadRequest;
use App\Models\Especialidad;

/**
 * CRUD de tipos de servicios (especialidades) y sus precios base
 * El "resource controller" contiene los métodos correspondientes a cada 
 *  una de las rutas que crea Route::resource() y que solo accede el administrador
 */
class EspecialidadController extends Controller {
    //GET /admin/especialidades
    public function index() {
        $especialidades = Especialidad::withCount(['tecnicos', 'incidencias'])
            ->orderBy('nombre_especialidad')
            ->get();
        return view('admin.especialidades.index', compact('especialidades'));
    }

    //GET /admin/especialidades/create
    public function create() {
        return view('admin.especialidades.create', ['especialidad' => new Especialidad()]);
    }

    //POST /admin/especialidades
    //Cuando se accede aquí, el EspecialidadRequest ya ha validado los datos.
    public function store(EspecialidadRequest $request) {
        Especialidad::create($request->validated());
        return redirect()->route('admin.especialidades.index')
            ->with('success', 'Especialidad creada correctamente');
    }

    //GET /admin/especialidades/{especialidad}/edit
    //Laravel busca la especialidad por id y la inyecta en el método,
    // en el caso de no existir devuelve un 404 automáticamente

    public function edit(Especialidad $especialidad) {
        return view('admin.especialidades.edit', compact('especialidad'));
    }

    //PUT /admin/especialidades/{especialidad}
    //La tabla comisiones guarda una copia del precio en "precio_base_aplicado"
    // ya que el precio base puede cambiar y no queremos que afecte a las comisiones ya calculadas
    public function update(EspecialidadRequest $request, Especialidad $especialidad) {
        $especialidad->update($request->validated());
        return redirect()->route('admin.especialidades.index')
            ->with('success', 'Especialidad actualizada correctamente');
    }

    //DELETE /admin/especialidades/{especialidad}
    //MySQL no deja eliminar una especialidad si tiene técnicos o incidencias asociadas, 
    // ya que las claves foráneas de tecnicos e incidencias tienen ON DELETE RESTRICT
    public function destroy(Especialidad $especialidad) {
        if($especialidad->tecnicos()->exists() || $especialidad->incidencias()->exists()) {
            return back()->with('error', 'No se puede eliminar la especialidad porque tiene técnicos o incidencias asociadas');
            }

        $especialidad->delete();
        return redirect()->route('admin.especialidades.index')
            ->with('success', 'Especialidad eliminada correctamente');
    }
}