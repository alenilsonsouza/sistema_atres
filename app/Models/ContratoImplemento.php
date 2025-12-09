<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContratoImplemento extends Model
{
    use HasFactory;

    public $fillable = [
        'contrato_id',
        'veiculo_id',
        'valor_adesao',
        'taxa_admin',
        'data_implemento',
        'data_saida'

    ];

    public function contrato() {
        return $this->belongsTo(Contrato::class);
    }

    public function veiculo() {
        return $this->belongsTo(Veiculo::class);
    }
}
