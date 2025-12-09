<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Funcionalide extends Model
{
    use HasFactory;

    public $fillable = [
        'tela_id',
        'nome',
        'obs'
    ];

    public function tela() {
        return $this->belongsTo(Tela::class);
    }

    public function usuarios() {
        return $this->belongsToMany(User::class, 'permissoes');
    }
}
