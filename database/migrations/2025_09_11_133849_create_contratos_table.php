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
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cadastro::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Veiculo::class)->constrained()->onDelete('cascade');
            $table->decimal('valor_conjunto', 10, 2);
            $table->boolean('cobrar_taxa_adm')->default(false);
            $table->integer('cotas');
            $table->decimal('valor_adesao', 10, 2);
            $table->date('data_contrato');
            $table->date('data_saida')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};
