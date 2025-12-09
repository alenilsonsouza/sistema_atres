<?php

use App\Models\Cadastro;
use App\Models\TipoReceitaDespesa;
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
        Schema::create('receita_despesas', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TipoReceitaDespesa::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Cadastro::class)->constrained()->onDelete('cascade');
            $table->decimal('valor_original', 10,2);
            $table->decimal('valor_recebido', 10, 2);
            $table->decimal('juros', 10, 2);
            $table->text('descricao');
            $table->date('data_referencia')->nullable();
            $table->date('data_vencimento')->nullable();
            $table->enum('situacao', ['PENDENTE', 'QUITADA', 'CANCELADA']);
            $table->date('data_quitado')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receita_despesas');
    }
};
