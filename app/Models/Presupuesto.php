<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presupuesto extends Model
{
protected $fillable = ['user_id', 'categoria_id', 'monto_limite', 'mes', 'anio'];

public function user() { return $this->belongsTo(User::class); }
public function categoria() { return $this->belongsTo(Categoria::class, 'categoria_id'); }
}
