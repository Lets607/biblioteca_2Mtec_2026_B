<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'GNRNOME' => [
                'required',
                'string',
                'min:3',
                'max:30',
                
                Rule::unique('GENEROS', 'GNRNOME')->ignore($this->route('genero'), 'GNRCODIGO'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'GNRNOME.required' => 'O campo :attribute é obrigatório.',
            'GNRNOME.string'   => 'O campo :attribute deve ser um texto válido.',
            'GNRNOME.min'      => 'O campo :attribute deve ter no mínimo :min caracteres.',
            'GNRNOME.max'      => 'O campo :attribute deve ter no máximo :max caracteres.',
            'GNRNOME.unique'   => 'Já existe um registro cadastrado com este :attribute.',
        ];
    }

    public function attributes(): array
    {
        return [
            'GNRNOME' => 'nome do gênero',
        ];
    }
}
