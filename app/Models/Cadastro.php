<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cadastro extends Model
{
    use HasFactory;

    public $fillable = [
        'nome',
        'document',
        'nascimento',
        'cob_correios',
        'inadimplente',
        'razao_social',
        'nome_fantasia',
        'inscr_estadual',
        'data_abertura',
        'tipo_cadastro',
        'anotacoes',
        'fornecedor'
    ];

    public function enderecos(){
        return $this->hasMany(Endereco::class);
    }

    public function telefones() {
        return $this->hasMany(Telefone::class);
    }

    public function emails() {
        return $this->hasMany(Email::class);
    }

    public function veiculos() {
        return $this->hasMany(Veiculo::class);
    }

    public function contratos() {
        return $this->hasMany(Contrato::class);
    }

    public function remessas() {
        return $this->hasMany(Remessa::class);
    }

    public function retornos() {
        return $this->hasMany(Retorno::class);
    }

    public function sinistros() {
        return $this->hasMany(Sinistro::class);
    }
}
