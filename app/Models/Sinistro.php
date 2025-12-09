<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sinistro extends Model
{
    use HasFactory;

    public $fillable = [
        'cadastro_id',
        'veiculo_id',
        'valor_sinistro',
        'situacao',
        'data_sinistro',
        'fornecedor_id',
        'nome_motorista',
        'obs',
    ];

    public function cadastro() {
        return $this->belongsTo(Cadastro::class);
    }

    public function veiculo() {
        return $this->belongsTo(Veiculo::class);
    }
}
