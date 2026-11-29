<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presupuesto extends Model
{
protected $fillable = ['user_id', 'categoria_id', 'monto_limite', 'mes', 'anio'];

public function user() { return $this->belongsTo(User::class); }
public function categoria() { return $this->belongsTo(Categoria::class, 'categoria_id'); }
protected $casts = ['monto_limite' => 'decimal:2'];
/** Gasto acumulado de la categoría en el mes del presupuesto, según la zona del usuario. */
public function gastado(string $zona): float
{
    $base = \Illuminate\Support\Carbon::create($this->anio, $this->mes, 1, 0, 0, 0, $zona);

    return (float) Transaccion::where('user_id', $this->user_id)
        ->where('categoria_id', $this->categoria_id)
        ->where('tipo', 'gasto')
        ->whereBetween('fecha', [$base->copy()->utc(), $base->copy()->endOfMonth()->utc()])
        ->sum('monto');
}
}
