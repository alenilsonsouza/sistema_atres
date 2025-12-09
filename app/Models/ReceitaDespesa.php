<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceitaDespesa extends Model
{
    use HasFactory;

    public $fillable = [
        'tipo_receita_despesa_id',
        'cadastro_id',
        'tipo',
        'valor_original',
        'valor_recebido',
        'juros',
        'descricao',
        'data_referencia',
        'data_vencimento',
        'situacao',
        'data_quitado',
    ];

    public function cadastro() {
        return $this->belongsTo(Cadastro::class);
    }

    public function tipo(){
        return $this->belongsTo(TipoReceitaDespesa::class, 'id', 'tipo_receita_despesa_id');
    }

    public function tipo_receita_despesa(){
        return $this->belongsTo(TipoReceitaDespesa::class, 'tipo_receita_despesa_id', 'id');
    }
}
