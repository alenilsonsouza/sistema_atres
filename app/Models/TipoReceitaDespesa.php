<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoReceitaDespesa extends Model
{
    use HasFactory;

    public $fillable = [
        'nome',
        'tipo'
    ];

    public function receitaDespesa() {
        return $this->hasMany(ReceitaDespesa::class);
    }
}
