<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReceitaDespesaRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tipo_receita_despesa_id' => 'required|numeric',
            'cadastro_id' => 'required|numeric',
            'tipo' => 'nullable|in:RECEITA,DESPESA',
            'valor_original' => 'required|string',
            'valor_recebido' => 'nullable|string',
            'juros' => 'nullable|string',
            'descricao' => 'nullable|string',
            'data_referencia' => 'nullable|date',
            'data_vencimento' => 'required|date',
            'situacao' => 'required|in:PENDENTE,QUITADA,CANCELADA',
            'data_quitado' => 'nullable|date',
        ];
    }
}
