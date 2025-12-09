<?php

use App\Models\Contrato;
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
        Schema::create('contrato_implementos', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Contrato::class);
            $table->foreignIdFor(Veiculo::class);
            $table->decimal('valor_adesao', 10,2)->nullable();
            $table->date('data_implemento');
            $table->date('data_saida');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contrato_implementos');
    }
};
