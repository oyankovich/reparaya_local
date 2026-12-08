<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

//CRUD de zonas
class ZonaController extends Controller {

    //GET /admin/zonas
    public function index() {
        $zonas = Zona::withCount(['comunidades', 'incidencias'])->orderBy('nombre')->get();
        return view('admin.zonas.index', compact('zonas'));
    }

    //GET /admin/zonas/create
    public function create() {
        return view('admin.zonas.create', ['zona' => new Zona()]);
    }

    //POST /admin/zonas
    public function store(Request $request) {

        Zona::create($this->validar($request));

        return redirect()->route('admin.zonas.index')->with('success', 'Zona creada correctamente.');
    }

    //GET /admin/zonas/{zona}/edit
    public function edit(Zona $zona) {
        return view('admin.zonas.edit', compact('zona'));
    }

    //PUT /admin/zonas/{zona}
    public function update(Request $request, Zona $zona) {
        $zona->update($this->validar($request, $zona));
        return redirect()->route('admin.zonas.index')->with('success', 'Zona actualizada correctamente.');
    }

    //DELETE /admin/zonas/{zona}
    //No se borra si se usa: las comunidades la necesitan (restrict) y las incidencias
    //perderían la zona, y con ella los datos de la API REST de servicios por zona
    public function destroy(Zona $zona) {
        if ($zona->comunidades()->exists() || $zona->incidencias()->exists()) {
            return back()->with('error', "No se puede eliminar la zona <<{$zona->nombre}>>: tiene comunidades o incidencias.");
        }

        $zona->delete();

        return redirect()->route('admin.zonas.index')->with('success', 'Zona eliminada correctamente.');
    }

    //Validación compartida por store y update.
    //Al editar se pasa la zona para que "unique" no choque con ella misma.
    private function validar(Request $request, ?Zona $zona = null): array {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('zonas', 'nombre')->ignore($zona?->id)],
        ], [
            'nombre.required' => 'El nombre de la zona es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'nombre.unique' => 'Ya existe una zona con ese nombre.',
        ]);
    }
}