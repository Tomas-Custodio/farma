<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('encomendas')) {
            throw new RuntimeException('A tabela encomendas não existe para ser reconciliada.');
        }

        if (! Schema::hasColumn('encomendas', 'empresa_id')) {
            Schema::table('encomendas', function (Blueprint $table) {
                $table->unsignedBigInteger('empresa_id')->nullable();
            });
        }

        if (Schema::hasColumn('encomendas', 'cliente_id')) {
            $encomendasAntigas = DB::table('encomendas')
                ->whereNotNull('cliente_id')
                ->get(['id', 'cliente_id', 'empresa_id']);

            foreach ($encomendasAntigas as $encomenda) {
                $empresas = DB::table('empresas')
                    ->where('user_id', $encomenda->cliente_id)
                    ->pluck('id');

                if ($empresas->count() !== 1) {
                    throw new RuntimeException(
                        'Não foi possível associar todas as encomendas antigas a uma única empresa. Os dados antigos foram mantidos.'
                    );
                }

                $empresaId = $empresas->first();

                if ($encomenda->empresa_id !== null && $encomenda->empresa_id != $empresaId) {
                    throw new RuntimeException(
                        'Uma encomenda antiga já está associada a uma empresa diferente. Os dados antigos foram mantidos.'
                    );
                }

                DB::table('encomendas')
                    ->where('id', $encomenda->id)
                    ->update(['empresa_id' => $empresaId]);
            }
        }

        if (DB::table('encomendas')->whereNull('empresa_id')->exists()) {
            throw new RuntimeException(
                'Existem encomendas sem empresa associada. A coluna cliente_id foi mantida.'
            );
        }

        $empresaColumn = collect(Schema::getColumns('encomendas'))->firstWhere('name', 'empresa_id');

        if ($empresaColumn['nullable']) {
            Schema::table('encomendas', function (Blueprint $table) {
                $table->unsignedBigInteger('empresa_id')->nullable(false)->change();
            });
        }

        if (! Schema::hasForeignKey('encomendas', ['empresa_id'])) {
            Schema::table('encomendas', function (Blueprint $table) {
                $table->foreign('empresa_id')->references('id')->on('empresas');
            });
        }

        if (Schema::hasColumn('encomendas', 'cliente_id')) {
            foreach (Schema::getForeignKeys('encomendas') as $foreignKey) {
                if (in_array('cliente_id', $foreignKey['columns'], true)) {
                    Schema::table('encomendas', function (Blueprint $table) use ($foreignKey) {
                        $table->dropForeign($foreignKey['name'] ?? $foreignKey['columns']);
                    });
                }
            }

            Schema::table('encomendas', function (Blueprint $table) {
                $table->dropColumn('cliente_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('encomendas') || ! Schema::hasColumn('encomendas', 'empresa_id')) {
            return;
        }

        if (! Schema::hasColumn('encomendas', 'cliente_id')) {
            Schema::table('encomendas', function (Blueprint $table) {
                $table->unsignedBigInteger('cliente_id')->nullable();
            });
        }

        $encomendas = DB::table('encomendas')
            ->whereNull('cliente_id')
            ->whereNotNull('empresa_id')
            ->get(['id', 'empresa_id']);

        foreach ($encomendas as $encomenda) {
            $userId = DB::table('empresas')
                ->where('id', $encomenda->empresa_id)
                ->value('user_id');

            if ($userId === null) {
                throw new RuntimeException(
                    'Não foi possível restaurar todos os cliente_id a partir das empresas.'
                );
            }

            DB::table('encomendas')
                ->where('id', $encomenda->id)
                ->update(['cliente_id' => $userId]);
        }

        if (DB::table('encomendas')->whereNull('cliente_id')->exists()) {
            throw new RuntimeException(
                'Existem encomendas sem cliente associado. A coluna empresa_id foi mantida.'
            );
        }

        foreach (Schema::getForeignKeys('encomendas') as $foreignKey) {
            if (in_array('empresa_id', $foreignKey['columns'], true)) {
                Schema::table('encomendas', function (Blueprint $table) use ($foreignKey) {
                    $table->dropForeign($foreignKey['name']);
                });
            }
        }

        Schema::table('encomendas', function (Blueprint $table) {
            $table->dropColumn('empresa_id');
        });
    }
};
