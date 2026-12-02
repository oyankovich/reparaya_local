<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tecnico extends Model
{
    protected $table = 'tecnicos';

    protected $fillable = ['usuario_id', 'nombre_completo', 'especialidad_id', 'disponible'];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class, 'especialidad_id');
    }

    public function incidencias(): HasMany
    {
        return $this->hasMany(Incidencia::class, 'tecnico_id');
    }

    //Actualiza el estado y se llama al asignar, reasignar y cancelar
    public function actualizarDisponibilidad(): void {

    $tieneActivas = $this->incidencias()->whereIn('estado', ['Asignada', 'En curso'])->exists();
    $this->update(['disponible' => !$tieneActivas]);
    }
}