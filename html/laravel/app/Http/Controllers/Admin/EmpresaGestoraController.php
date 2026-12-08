<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmpresaGestora;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

//CRUD de empresas gestoras desde el admin. Al igual que un técnico son dos registros.
class EmpresaGestoraController extends Controller {

    //GET /admin/gestoras
    public function index(){
        $gestoras = EmpresaGestora::with('usuario')
            ->withCount('comunidades')
            ->orderBy('nombre_empresa')
            ->get();

            return view('admin.gestoras.index', compact('gestoras'));
    }

    //GET /admin/gestoras/create
    public function create() {
        return view('admin.gestoras.create', ['gestora' => new EmpresaGestora()]);
    }

    //POST /admin/gestoras
    public function store(Request $request) {
        $datos = $this->validar($request);

        DB::transaction(function () use ($datos) {
            $usuario = Usuario::create([
                'nombre' => $datos['nombre_empresa'],
                'email' => $datos['email'],
                'telefono' => $datos['telefono'] ?? null,
                'password' => Hash::make($datos['password']),
                'rol' => 'gestora',
            ]);

            EmpresaGestora::create([
                'usuario_id' => $usuario->id,
                'nombre_empresa' => $datos['nombre_empresa'],
                'cif' => strtoupper($datos['cif']),
                'telefono' => $datos['telefono'] ?? null,
                'porcentaje_comision' => $datos['porcentaje_comision'],
            ]);
        });

        return redirect()->route('admin.gestoras.index')->with('success', 'Empresa gestora dada de alta. Ya puede iniciar sesión con su email y contraseña.');
    }

    //GET /admin/gestoras/{gestora}/edit
    public function edit(EmpresaGestora $gestora) {
        return view('admin.gestoras.edit', compact('gestora'));
    }

    //PUT /admin/gestoras/{gestora}
    //Cambiar el % no cambia las comisiones ya generadas, cada comnisión guardar su porcentaje_aplicado
    public function update(Request $request, EmpresaGestora $gestora) {
        $datos = $this->validar($request, $gestora);

        DB::transaction(function () use ($datos, $gestora) {
            $cambiarUsuario = [
                'nombre' => $datos['nombre_empresa'],
                'email' => $datos['email'],
                'telefono' => $datos['telefono'] ?? null,
            ];

            //La contraseña solo cambia si se ha escrito una nueva
            if (!empty($datos['password'])) {
                $cambiarUsuario['password'] = Hash::make($datos['password']);
            }

            $gestora->usuario->update($cambiarUsuario);

            $gestora->update([
                'nombre_empresa' => $datos['nombre_empresa'],
                'cif' => strtoupper($datos['cif']),
                'telefono' => $datos['telefono'] ?? null,
                'porcentaje_comision' => $datos['porcentaje_comision'],
            ]);
        });

        return redirect()->route('admin.gestoras.index')->with('success', 'Empresa gestora actualizada correctamente');
    }

    //DELETE /admin/gestoras/{gestora}
    //Si se borra una gestora se borrarían las comunidades asociadas a ella,
    //por esa razón solo se deja borrar si no tienen ningun
    public function destroy(EmpresaGestora $gestora) {

        if ($gestora->comunidades()->exists()) {
            return back()->with('error', "No se puede eliminar <<{$gestora->nombre_empresa}>>: tiene comunidades.");
        }

        $gestora->usuario->delete();

        return redirect()->route('admin.gestoras.index')->with('success', 'Empresa gestora y cuenta de acceso eliminadas');
    }

    //Realizamos una validación compartida: Al editar se pasa la gestora para que los 'unique' no choquen con ella misma.
    private function validar(Request $request, ?EmpresaGestora $gestora = null): array {

        return $request->validate([
            'nombre_empresa' => ['required', 'string', 'max:150'],
            'cif' => ['required', 'string', 'max:20', Rule::unique('empresas_gestoras', 'cif')->ignore($gestora?->id)],
            'telefono' => ['nullable', 'string', 'max:20'],
            'porcentaje_comision' => ['required', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
            'email' => ['required', 'email', 'max:100', Rule::unique('usuarios', 'email')->ignore($gestora?->usuario_id)],
            // Obligatoria al crear; al editar, vacía = se mantiene la actual
            'password' => [$gestora ? 'nullable' : 'required', 'string', 'min:6', 'confirmed'],
        ], [
            'nombre_empresa.required' => 'El nombre de la empresa es obligatorio.',
            'cif.required' => 'El CIF es obligatorio.',
            'cif.unique' => 'Ya existe una gestora con ese CIF.',
            'porcentaje_comision.required' => 'El porcentaje de comisión es obligatorio.',
            'porcentaje_comision.numeric' => 'El porcentaje tiene que ser un número.',
            'porcentaje_comision.min' => 'El porcentaje no puede ser negativo.',
            'porcentaje_comision.max' => 'El porcentaje no puede ser mayor que 100.',
            'porcentaje_comision.decimal' => 'El porcentaje admite como máximo 2 decimales.',
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'El email no tiene un formato válido.',
            'email.unique' => 'Ya existe un usuario con ese email.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las dos contraseñas no coinciden.', 
        ]);
    }
}