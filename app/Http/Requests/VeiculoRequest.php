<?php

namespace App\Http\Requests;

use App\Services\Moeda;
use Illuminate\Foundation\Http\FormRequest;

class VeiculoRequest extends FormRequest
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
            'placa' => 'required',
            'estado' => 'required',
            'cidade' => 'required',
            'chassi' => 'required',
            'renavan' => 'required',
            'categoria_id' => 'required',
            'especie_tipo' => 'required',
            'marca_model' => 'required',
            'ano_fabricacao' => 'required|numeric',
            'ano_modelo' => 'required|numeric',
            'cor' => 'required',
            'rastreador_id' => 'nullable',
            'valor_venda' => 'required',
            'data_vistoria' => 'nullable|date',
            'observacoes' => 'nullable',
        ];
    }
}
