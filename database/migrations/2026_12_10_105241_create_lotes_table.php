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
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produto_id')->constrained('produtos');

            $table->string('numero_lote');
            $table->date('data_fabrico');
            $table->date('data_validade');

            $table->unsignedInteger('quantidade_inicial');
            $table->unsignedInteger('quantidade_atual')->default(0);

            $table->unique(['produto_id', 'numero_lote']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
