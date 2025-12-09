<?php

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
        Schema::create('cadastros', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('document')->unique()->comment('Cadastro de CPF ou CNPJ');
            $table->date('nascimento')->nullable();
            $table->boolean('cob_correios')->default(false);
            $table->boolean('inadimplente')->default(false);
            $table->string('razao_social')->nullable();
            $table->string('nome_fantasia')->nullable();
            $table->string('inscr_estadual')->nullable();
            $table->date('data_abertura')->nullable();
            $table->enum('tipo_cadatro', ['PF', 'PJ'])->default('PF');
            $table->text('anotacoes')->nullable();
            $table->string('email')->nullable();
            $table->boolean('fornecedor')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadastros');
    }
};
