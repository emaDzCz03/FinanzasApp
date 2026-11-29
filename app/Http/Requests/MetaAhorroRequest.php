<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
   use Illuminate\Validation\Rule;

class MetaAhorroRequest extends FormRequest
{


public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'nombre' => ['required', 'string', 'max:150'],
        'monto_objetivo' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
        'fecha_limite' => [
            'required', 'date',
            // Solo al crear exigimos fecha futura; al editar una meta vencida no debe bloquearse
            Rule::when($this->isMethod('post'), [
                'after_or_equal:' . now($this->user()->zona_horaria)->toDateString(),
            ]),
        ],
    ];
}
}
