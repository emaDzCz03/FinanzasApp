<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{

public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'nombre' => [
            'required', 'string', 'max:100',
            Rule::unique('categorias')
                ->where('user_id', $this->user()->id)
                ->where('tipo', $this->tipo)
                ->ignore($this->route('categoria')),
        ],
        'tipo' => ['required', 'in:ingreso,gasto'],
    ];
}
}