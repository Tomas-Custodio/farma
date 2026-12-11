<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CarrinhoItemControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_add_saves_the_product_and_increases_existing_cart_item(): void
    {
        $user = $this->createUser();
        $categoria = Categoria::create(['nome' => 'Medicamentos']);
        $produto = Produto::create([
            'nome' => 'Paracetamol',
            'dosagem' => '500mg',
            'categoria_id' => $categoria->id,
            'preco_venda' => '1.50',
            'stock_minimo' => 5,
        ]);

        $this->actingAs($user)
            ->postJson('/carrinho-itens', ['produto_id' => $produto->id])
            ->assertOk()
            ->assertJsonPath('item.produto_id', $produto->id);

        $this->actingAs($user)
            ->postJson('/carrinho-itens', ['produto_id' => $produto->id])
            ->assertOk()
            ->assertJsonPath('item.quantidade', 2);

        $this->assertDatabaseHas('carrinho_itens', [
            'produto_id' => $produto->id,
            'produto_nome' => 'Paracetamol',
            'produto_preco' => '1.50',
            'quantidade' => 2,
        ]);
    }

    public function test_guest_cannot_access_the_cart(): void
    {
        $this->getJson('/carrinho-itens')->assertUnauthorized();
    }

    private function createUser(): User
    {
        $userId = DB::table('users')->insertGetId([
            'nome' => 'Utilizador de teste',
            'papel' => 'cliente',
            'email' => 'cliente@example.test',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::findOrFail($userId);
    }
}
