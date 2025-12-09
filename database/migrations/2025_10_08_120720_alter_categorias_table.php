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
            $table->dropColumn('taxa_adm');
            $table->dropColumn('taxa_assit_24h');
            $table->dropColumn('taxa_rastreador');
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->decimal('taxa_adm', 10,2)->nullable();
            $table->decimal('taxa_assit_24h',10,2)->nullable();
            $table->decimal('taxa_rastreador',10,2)->nullable();
            
        });
    }
};
