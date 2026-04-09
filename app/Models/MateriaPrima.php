<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriaPrima extends Model
{
    protected $table = 'materia_prima';
    protected $primaryKey = 'id_materia_prima';
    protected $fillable = [
        'nombre_materia',
        'unidad_fija',
        'stock_actual',
        'stock_inicial',
        'fecha_ingreso'
    ];

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_materia_prima', 'id_materia_prima', 'id_pan')
                    ->withPivot('cantidad_necesaria')
                    ->withTimestamps();
    }
}
