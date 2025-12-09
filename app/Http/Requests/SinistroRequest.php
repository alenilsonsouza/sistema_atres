<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SinistroRequest extends FormRequest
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
            'valor_sinistro' => 'required|string',
            'data_sinistro' => 'required|date',
            'situacao' => 'required',
            'fornecedor_id' => 'required|numeric',
            'nome_motorista' => 'required|string',
            'obs' => 'nullable|string',
        ];
    }
}
