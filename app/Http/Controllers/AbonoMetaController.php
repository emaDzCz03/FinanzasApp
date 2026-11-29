<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AbonoMetaRequest;
use App\Models\AbonoMeta;
use App\Models\MetaAhorro;
use Illuminate\Support\Facades\Gate;

class AbonoMetaController extends Controller
{


public function store(AbonoMetaRequest $request, MetaAhorro $meta)
{
    Gate::authorize('update', $meta);

    $meta->abonos()->create($request->validated());

    return redirect()->route('metas.show', $meta)
        ->with('status', 'Abono registrado.');
}

public function destroy(MetaAhorro $meta, AbonoMeta $abono)
{
    Gate::authorize('update', $meta);

    // Evita borrar un abono de otra meta usando una URL manipulada
    abort_unless($abono->meta_ahorro_id === $meta->id, 404);

    $abono->delete();

    return redirect()->route('metas.show', $meta)
        ->with('status', 'Abono eliminado.');
}
}
