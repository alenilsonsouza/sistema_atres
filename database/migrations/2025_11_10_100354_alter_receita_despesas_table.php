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
            $table->decimal('valor_recebido', 10,2)->nullable()->change();
            $table->decimal('juros', 10,2)->nullable()->change();
            $table->text('descricao')->nullable()->change();
            $table->date('data_referencia')->nullable()->change();
            $table->date('data_vencimento')->nullable()->change();
            $table->date('data_quitado')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('receita_despesas', function (Blueprint $table) {
            $table->decimal('valor_recebido', 10,2)->change();
            $table->decimal('juros', 10,2)->change();
            $table->text('descricao')->change();
            $table->date('data_referencia')->change();
            $table->date('data_vencimento')->change();
            $table->date('data_quitado')->change();
        });
    }
};
