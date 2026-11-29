<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PresupuestoRequest extends FormRequest
{


public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'categoria_id' => [
            'required',
            Rule::exists('categorias', 'id')
                ->where('user_id', $this->user()->id)
                ->where('tipo', 'gasto'),
            Rule::unique('presupuestos')
                ->where(fn ($q) => $q->where('user_id', $this->user()->id)
                    ->where('mes', $this->mes)
                    ->where('anio', $this->anio))
                ->ignore($this->route('presupuesto')),
        ],
        'monto_limite' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
        'mes' => ['required', 'integer', 'between:1,12'],
        'anio' => ['required', 'integer', 'between:2000,2100'],
    ];
}

public function messages(): array
{
    return [
        'categoria_id.unique' => 'Ya tienes un presupuesto para esa categoría en ese mes.',
    ];
}
}
