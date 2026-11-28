<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{

protected $fillable = ['user_id', 'nombre', 'tipo'];

public function user() { return $this->belongsTo(User::class); }
public function transacciones() { return $this->hasMany(Transaccion::class, 'categoria_id'); }
public function presupuestos() { return $this->hasMany(Presupuesto::class, 'categoria_id'); }
//public function transacciones() { return $this->hasMany(Transaccion::class); }
//public function user() { return $this->belongsTo(User::class); }
}
