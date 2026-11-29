<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbonoMeta extends Model
{

protected $table = 'abonos_meta';
protected $fillable = ['meta_ahorro_id', 'monto', 'fecha', 'nota'];
protected $casts = ['monto' => 'decimal:2', 'fecha' => 'date'];

public function meta() { return $this->belongsTo(MetaAhorro::class, 'meta_ahorro_id'); }
}
