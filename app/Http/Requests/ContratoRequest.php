<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContratoRequest extends FormRequest
{
    

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cadastro_id' => 'required|numeric',
            'veiculo_id' => 'required|numeric',
            'valor_adesao' => 'required|numeric',
            'cobrar_taxa_adm' => 'required|boolean',
            'data_contrato' => 'date|required',
            'data_saida' => 'date|nullable'
        ];
    }
}
