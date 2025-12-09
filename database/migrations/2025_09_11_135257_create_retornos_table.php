<?php

use App\Models\Cadastro;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('retornos', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cadastro::class)->constrained()->onDelete('cascade');
            $table->date('data_vencimento');
            $table->decimal('valor_titulo', 10,2)->nullable();
            $table->date('data_pagamento')->nullable();
            $table->string('nosso_numero');
            $table->string('situacao');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retornos');
    }
};
