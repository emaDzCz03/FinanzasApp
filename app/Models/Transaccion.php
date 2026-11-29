<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Transaccion extends Model
{
    //Declara las tablas 
protected $table = 'transacciones';
protected $fillable = ['user_id', 'categoria_id', 'tipo', 'monto', 'fecha', 'descripcion'];
protected $casts = ['fecha' => 'datetime', 'monto' => 'decimal:2'];

public function user() { return $this->belongsTo(User::class); }
public function categoria() { return $this->belongsTo(Categoria::class); }

public function scopeFiltrar($query, array $filtros, string $zona = 'UTC')
{
    return $query
        ->when($filtros['desde'] ?? null, fn ($q, $v) =>
            $q->where('fecha', '>=', Carbon::parse($v, $zona)->startOfDay()->utc()))
        ->when($filtros['hasta'] ?? null, fn ($q, $v) =>
            $q->where('fecha', '<=', Carbon::parse($v, $zona)->endOfDay()->utc()))
        ->when($filtros['categoria_id'] ?? null, fn ($q, $v) => $q->where('categoria_id', $v))
        ->when($filtros['tipo'] ?? null, fn ($q, $v) => $q->where('tipo', $v))
        ->when($filtros['buscar'] ?? null, fn ($q, $v) =>
            $q->where('descripcion', 'like', '%' . addcslashes($v, '%_\\') . '%'))
        ->when($filtros['mes'] ?? null, function ($q, $v) use ($zona) {
            // 'mes' llega como YYYY-MM (input type="month"); el "!" evita desbordes de día
            try {
                $inicio = Carbon::createFromFormat('!Y-m', $v, $zona)->startOfMonth();
            } catch (\Throwable $e) {
                return $q;
            }

            return $q->whereBetween('fecha', [$inicio->copy()->utc(), $inicio->copy()->endOfMonth()->utc()]);
        });
}
        
}
