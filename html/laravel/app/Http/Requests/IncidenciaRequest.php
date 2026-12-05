<?php
namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class IncidenciaRequest extends FormRequest {

    //El control de acceso ya lo hace el middleware 'role:admin' de la ruta
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        $reglas = [
            'especialidad_id' => ['required', 'exists:especialidades,id'],
            'zona_id' => ['required', 'exists:zonas,id'],
            'direccion' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'fecha_servicio' => ['required', 'date'],
            'tipo_urgencia' => ['required', Rule::in(['Estándar', 'Urgente'])],
        ];

        //El cliente solo elige al crear; 
        if ($this->isMethod('post')) {
            $reglas['cliente_id'] = ['required', Rule::exists('usuarios', 'id')->where('rol', 'particular')];
        }

        return $reglas;
    }

    //Comprobaciones que se hacen después de las reglas normales a través de after()
    public function after(): array {
        return [
            function (Validator $validator) {
            //Verificamos si la fecha o la urgencia ya tiene errores para no seguir
                if ($validator->errors()->hasAny(['fecha_servicio', 'tipo_urgencia'])) {
                    return;
                }

                $fecha = Carbon::parse($this->input('fecha_servicio'));
                $urgencia = $this->input('tipo_urgencia');

                $incidencia = $this->route('incidencia');
                if ($incidencia && $incidencia->fecha_servicio->format('Y-m-d H:i') === $fecha->format('Y-m-d H:i') && $incidencia->tipo_urgencia === $urgencia) {
                    return;
                }

                if ($fecha->isPast()) {
                    $validator->errors()->add('fecha_servicio', 'La fecha del servicio tiene que ser futura.');
                } elseif ($urgencia === 'Estándar' && $fecha->lt(now()->addHours(48))) {
                    $validator->errors()->add('fecha_servicio', 'Los avisos Estándar necesitan al menos 48 horas de antelación. Para antes, márcalo como Urgente.');
                }
            },
        ];
    }

    public function messages(): array {
        return [
            'cliente_id.required' => 'Elige el cliente',
            'cliente_id.exists' => 'El cliente elegido no existe o no es un cliente particular',
            'especialidad_id.required' => 'Elige el tipo de servicio',
            'especialidad_id.exists' => 'El servicio elegido no existe',
            'zona_id.required' => 'Elige la zona',
            'zona_id.exists' => 'La zona elegida no existe',
            'direccion.required' => 'La dirección es obligatoria',
            'direccion.max' => 'La dirección no puede superar los 255 caracteres',
            'descripcion.required' => 'Describe la avería',
            'fecha_servicio.required' => 'Indique la fecha y la hora del servicio',
            'fecha_servicio.date' => 'La fecha del servicio no es válida',
            'tipo_urgencia.required' => 'Elige la urgencia',
            'tipo_urgencia.in' => 'La urgencia tiene que ser Estándar o Urgente',
        ];
    }
}
