<?php

use App\Models\Cadastro;
use App\Models\Veiculo;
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
        Schema::create('sinistros', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cadastro::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Veiculo::class)->constrained()->onDelete('cascade');
            $table->decimal('valor_sinistro', 10, 2);
            $table->enum('situacao', ['QUITADA', 'PENDENTE']);
            $table->date('data_sinistro');
            $table->foreignIdFor(Cadastro::class, 'fornecedor_id');
            $table->string('nome_motorista');
            $table->text('obs')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sinistros');
    }
};
