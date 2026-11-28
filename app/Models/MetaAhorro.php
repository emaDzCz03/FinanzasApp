<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaAhorro extends Model
{
    //
    protected $table = 'metas_ahorro';
protected $fillable = ['user_id', 'nombre', 'monto_objetivo', 'fecha_limite'];

public function abonos() { return $this->hasMany(AbonoMeta::class, 'meta_ahorro_id'); }
}
