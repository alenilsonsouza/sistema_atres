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
        Schema::table('contrato_implementos', function (Blueprint $table) {
            $table->boolean('taxa_admin')->default(false)->after('valor_adesao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contrato_implementos', function (Blueprint $table) {
            $table->dropColumn('taxa_admin');
        });
    }
};
