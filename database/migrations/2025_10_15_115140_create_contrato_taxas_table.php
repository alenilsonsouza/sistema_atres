<?php

use App\Models\Contrato;
use App\Models\ContratoImplemento;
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
        Schema::create('contrato_taxas', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Contrato::class)->nullable();
            $table->foreignIdFor(ContratoImplemento::class)->nullable();
            $table->string('nome');
            $table->decimal('valor', 10,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contrato_taxas');
    }
};
