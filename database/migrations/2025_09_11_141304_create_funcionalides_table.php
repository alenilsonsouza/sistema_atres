<?php

use App\Models\Tela;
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
        Schema::create('funcionalides', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Tela::class)->constrained()->onDelete('cascade');
            $table->string('nome');
            $table->text('obs')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionalides');
    }
};
