<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // luego puedes meter policies
    }

    public function rules()
    {
        return [
            'nombre' => ['required', 'string', 'min:2'],
            'apellido' => ['required', 'string', 'min:2'],
            'email' => [
                'required',
                'email',
                'unique:users,email',
            ],

            'cedula_tipo' => ['required', 'in:V,E,J'],
            'cedula_numero' => [
                'required',
                'digits_between:6,9',
                Rule::unique('teachers', 'cedula_numero')
                    ->where(function ($query) {
                        return $query->where('cedula_tipo', $this->cedula_tipo);
                    }),
            ],
            'telefono_codigo' => ['required', 'in:0412,0414,0416,0424,0426'],
            'telefono_numero' => ['required', 'digits:7'],
        ];
    }


    public function messages(): array
    {
        return [

            'telefono.regex' => 'El teléfono debe ser venezolano (0412, 0414, 0416, 0424, 0426 o 0212).',

            'cedula.regex' => 'Formato válido: V-12345678 o E-12345678.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'cedula' => strtoupper(
                str_replace(' ', '', $this->cedula)
            ),
            'telefono' => preg_replace('/\D/', '', $this->telefono),
        ]);
    }
}
