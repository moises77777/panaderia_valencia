<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'id_pan';
    protected $fillable = [
        'nombre_pan',
        'precio',
        'stock_disponible',
        'stock_inicial',
        'imagen'
    ];

    public function materiasPrimas()
    {
        return $this->belongsToMany(MateriaPrima::class, 'producto_materia_prima', 'id_pan', 'id_materia_prima')
                    ->withPivot('cantidad_necesaria')
                    ->withTimestamps();
    }

    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class, 'id_pan', 'id_pan');
    }
}
