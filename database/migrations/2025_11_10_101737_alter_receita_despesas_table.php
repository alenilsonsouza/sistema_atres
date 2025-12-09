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
        Schema::table('receita_despesas', function (Blueprint $table) {
            $table->enum('tipo',['RECEITA','DESPESA'])->default('RECEITA')->after('cadastro_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('receita_despesas', function (Blueprint $table) {
            $table->dropColumn('tipo');
        });
    }
};
