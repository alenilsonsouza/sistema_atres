<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    use HasFactory;

    public $fillable = [
        'cadastro_id',
        'placa',
        'estado',
        'cidade',
        'chassi',
        'renavan',
        'categoria_id',
        'especie_tipo',
        'marca_model',
        'ano_fabricacao',
        'ano_modelo',
        'cor',
        'rastreador_id',
        'valor_venda',
        'data_vistoria',
        'observacoes',
    ];

    public function cadastro() {
        return $this->belongsTo(Cadastro::class);
    }

    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }
}
