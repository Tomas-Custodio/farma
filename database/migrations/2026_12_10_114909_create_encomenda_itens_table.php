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
        Schema::create('encomenda_itens', function (Blueprint $table) {
            
            $table->id();

            $table->foreignId('encomenda_id')->constrained('encomendas');
            $table->foreignId('produto_id')->constrained('produtos');

            $table->unsignedInteger('quantidade');
            $table->decimal('preco', 12, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encomenda_itens');
    }
};
