<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContratoImplementoRequest extends FormRequest
{
    

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contrato_id' => 'required|numeric',
            'veiculo_id' => 'required|numeric',
            'valor_adesao' => 'required',
            'taxa_admin' => 'required|boolean',
            'data_implemento' => 'date|required',
            'data_saida' => 'date|nullable',
        ];
    }
}
