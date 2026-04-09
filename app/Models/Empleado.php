<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $table = 'empleado';
    protected $primaryKey = 'id_empleado';
    protected $fillable = ['nombre_empleado', 'rol', 'salario', 'fecha_contratacion', 'estado'];

    public function compras()
    {
        return $this->hasMany(Compra::class, 'id_empleado', 'id_empleado');
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'id_empleado', 'id_empleado');
    }
}
