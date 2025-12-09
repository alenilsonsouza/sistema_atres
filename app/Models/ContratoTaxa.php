<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContratoTaxa extends Model
{
    use HasFactory;

    public $fillable = [
        'contrato_id',
        'nome',
        'valor'
    ];

    public function contrato() {
        return $this->belongsTo(Contrato::class);
    }
}
