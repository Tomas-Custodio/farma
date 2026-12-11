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
        Schema::create('carrinho_itens', function (Blueprint $table) {

            $table->id();

            $table->foreignId('carrinho_id')->constrained('carrinhos');
            $table->foreignId('produto_id')->constrained('produtos');

            $table->string('produto_nome');
            $table->decimal('produto_preco', 10, 2);

            $table->unsignedInteger('quantidade');
            $table->unique(['carrinho_id', 'produto_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carrinho_itens');
    }
};
