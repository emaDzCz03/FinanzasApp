<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AbonoMetaRequest extends FormRequest
{
public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'monto' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
        'fecha' => ['required', 'date', 'before_or_equal:' . now($this->user()->zona_horaria)->toDateString()],
        'nota' => ['nullable', 'string', 'max:255'],
    ];
}
}
