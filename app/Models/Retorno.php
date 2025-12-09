<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Retorno extends Model
{
    use HasFactory;

    public $fillable = [
        'cadastro_id',
        'data_vencimento',
        'valor_titulo',
        'data_pagamento',
        'nosso_numero',
        'situacao'
    ];

    public function cadastro() {
        return $this->belongsTo(Cadastro::class);
    }
}
