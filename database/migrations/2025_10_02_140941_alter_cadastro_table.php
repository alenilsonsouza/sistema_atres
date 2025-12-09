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
        Schema::table('cadastros', function (Blueprint $table) {
            $table->dropColumn('tipo_cadatro');
            $table->enum('tipo_cadastro',['PF','PJ'])->default('PF')->after('data_abertura');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cadastros', function (Blueprint $table) {
            $table->dropColumn('tipo_cadastro');
            $table->enum('tipo_cadatro',['PF','PJ'])->default('PF')->after('data_abertura');
        });
    }
};
