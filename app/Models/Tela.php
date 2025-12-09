<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tela extends Model
{
    use HasFactory;

    public $fillablle = [
        'nome',
        'descricao'
    ];

    public function funcionalidades(){
        return $this->hasMany(Funcionalide::class);
    }

}
