<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Telefone extends Model
{
    use HasFactory;

    public $fillable = [
        'cadastro_id',
        'telefone',
        'tipo'
    ];

    public function cadastro() {
        return $this->belongsTo(Cadastro::class);
    }
}
