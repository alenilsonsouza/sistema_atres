<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    use HasFactory;

    public $fillable = [
        'cadastro_id',
        'veiculo_id',
        'cobrar_taxa_adm',
        'valor_adesao',
        'data_contrato',
        'data_saida',
    ];

    public function cadastro() {
        return $this->belongsTo(Cadastro::class);
    }

    public function veiculo() {
        return $this->belongsTo(Veiculo::class);
    }

    public function taxas() {
        return $this->hasMany(ContratoTaxa::class);
    }

    public function implementos() {
        return $this->hasMany(ContratoImplemento::class);
    }
}
