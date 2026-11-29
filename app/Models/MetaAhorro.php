<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MetaAhorro extends Model
{


protected $table = 'metas_ahorro';
protected $fillable = ['user_id', 'nombre', 'monto_objetivo', 'fecha_limite'];
protected $casts = ['monto_objetivo' => 'decimal:2', 'fecha_limite' => 'date'];

public function user() { return $this->belongsTo(User::class); }
public function abonos() { return $this->hasMany(AbonoMeta::class, 'meta_ahorro_id'); }

/** Capital acumulado: se calcula siempre con los abonos, nunca se guarda. */
public function acumulado(): float
{
    return (float) $this->abonos()->sum('monto');
}

public function porcentaje(float $acumulado): float
{
    $objetivo = (float) $this->monto_objetivo;

    return $objetivo > 0 ? round($acumulado / $objetivo * 100, 1) : 0;
}

/** Días hasta la fecha límite (negativo si ya venció), según la zona del usuario. */
public function diasRestantes(string $zona): int
{
    $hoy = Carbon::parse(now($zona)->toDateString());

    return (int) $hoy->diffInDays($this->fecha_limite->copy()->startOfDay(), false);
}
}
