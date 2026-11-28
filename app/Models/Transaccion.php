<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaccion extends Model
{
    //Declara las tablas 
protected $table = 'transacciones';
protected $fillable = ['user_id', 'categoria_id', 'tipo', 'monto', 'fecha', 'descripcion'];
protected $casts = ['fecha' => 'datetime', 'monto' => 'decimal:2'];

public function user() { return $this->belongsTo(User::class); }
public function categoria() { return $this->belongsTo(Categoria::class); }
}
