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
        Schema::table('categorias', function (Blueprint $table) {
            $table->enum('tipo', ['TAXA_ADMINISTRATIVA','ASSISTENCIA_24H', 'RASTREADOR', 'PLANO_ODONTOLOGICO', 'PLANO_SAUDE','PLANO_TELEFONICO', 'SEGURO_VIDA'])->default('TAXA_ADMINISTRATIVA')->after('nome');
            $table->decimal('valor', 10,2)->after('nome');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->dropColumn('tipo');
            $table->dropColumn('valor');
        });
    }
};
