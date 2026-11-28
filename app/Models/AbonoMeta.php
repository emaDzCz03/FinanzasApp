<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbonoMeta extends Model
{
    //
    protected $table = 'abonos_meta';
protected $fillable = ['meta_ahorro_id', 'monto', 'fecha', 'nota'];

public function meta() { return $this->belongsTo(MetaAhorro::class, 'meta_ahorro_id'); }
}
