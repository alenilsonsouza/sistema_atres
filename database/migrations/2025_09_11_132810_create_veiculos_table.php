<?php

use App\Models\Cadastro;
use App\Models\Categoria;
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
        Schema::create('veiculos', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cadastro::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Categoria::class, 'rastreador_id')->nullable();
            $table->foreignIdFor(Categoria::class, 'categoria_id');
            $table->string('placa')->unique();
            $table->string('estado');
            $table->string('cidade');
            $table->string('chassi');
            $table->string('renavan');
            
            $table->string('especie_tipo')->nullable();
            $table->string('marca_model')->nullable();
            $table->string('ano_fabricacao')->nullable();
            $table->string('ano_modelo')->nullable();
            $table->string('cor');
            $table->decimal('valor_venda', 10 ,2);
            $table->date('data_vistoria');
            $table->text('observacoes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('veiculos');
    }
};
