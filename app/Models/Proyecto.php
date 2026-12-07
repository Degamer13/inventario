<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'codigo',
        'nombre',
        'centro_costos',
        'empresa',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    /**
     * Texto combinado que se muestra en los selectores: "CÓDIGO - NOMBRE".
     */
    public function getCodigoNombreAttribute(): string
    {
        return $this->codigo . ' - ' . $this->nombre;
    }
}
