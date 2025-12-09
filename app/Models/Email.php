<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory;

    public $fillable = [
        'cadastro_id',
        'nome'
    ];

    public function cadastro() {
        return $this->belongsTo(Cadastro::class);
    }
}
