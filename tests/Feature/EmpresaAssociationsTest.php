<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EmpresaAssociationsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_a_user_can_create_a_cart_linked_to_their_account(): void
    {
        $userId = DB::table('users')->insertGetId([
            'nome' => 'Utilizador de teste',
            'papel' => 'cliente',
            'email' => 'cliente-carrinho@example.test',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $user = User::findOrFail($userId);

        $carrinho = $user->carrinho()->create([
            'estado' => 'aberto',
        ]);

        $this->assertDatabaseHas('carrinhos', [
            'id' => $carrinho->id,
            'user_id' => $user->id,
        ]);
    }
}
