<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contratos extends Model
{
    use HasFactory;

    protected $table = 'contratos';

    protected $fillable = [
        'nombre_cliente',
        'monto',
        'fecha_inicio',
        'fecha_fin',
        'alcance_contrato',
        'estado',
    ];
}
