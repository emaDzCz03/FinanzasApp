<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

class TransaccionRequest extends FormRequest
{


public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'tipo' => ['required', 'in:ingreso,gasto'],
        'categoria_id' => [
            'required',
            Rule::exists('categorias', 'id')
                ->where('user_id', $this->user()->id)
                ->where('tipo', $this->tipo),
        ],
        'monto' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
        'fecha' => ['required', 'date'],
        'descripcion' => ['nullable', 'string', 'max:500'],
    ];
}


public function datos(): array
{
    $datos = $this->validated();
    $datos['fecha'] = Carbon::parse($datos['fecha'], $this->user()->zona_horaria)->utc();

    return $datos;
}
}
