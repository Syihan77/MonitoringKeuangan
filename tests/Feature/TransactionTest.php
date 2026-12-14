<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CategorySeeder::class);

        $this->user = User::factory()->create();
        $this->category = Category::query()->where('name', 'Penjualan')->firstOrFail();
    }

    public function test_user_can_create_a_transaction(): void
    {
        $response = $this->actingAs($this->user)->postJson(route('transactions.store'), [
            'description' => 'Penjualan dari test',
            'category_id' => $this->category->id,
            'type' => 'income',
            'amount' => 150000,
            'date' => now()->format('Y-m-d'),
            'notes' => 'catatan test',
            'status' => 'completed',
        ]);

        $response->assertCreated()
            ->assertJsonPath('transaction.description', 'Penjualan dari test')
            ->assertJsonPath('transaction.category', 'Penjualan');

        $this->assertDatabaseHas('transactions', [
            'user_id' => $this->user->id,
            'description' => 'Penjualan dari test',
        ]);
    }

    public function test_transaction_validation_rejects_invalid_data(): void
    {
        $response = $this->actingAs($this->user)->postJson(route('transactions.store'), [
            'description' => '',
            'type' => 'income',
            'amount' => 0,
            'date' => 'bukan-tanggal',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['description', 'amount', 'date']);
    }

    public function test_user_can_update_their_own_transaction(): void
    {
        $transaction = Transaction::factory()->for($this->user)->create([
            'description' => 'Lama',
        ]);

        $response = $this->actingAs($this->user)->putJson(route('transactions.update', $transaction), [
            'description' => 'Baru',
            'category_id' => $this->category->id,
            'type' => 'expense',
            'amount' => 75000,
            'date' => now()->format('Y-m-d'),
            'status' => 'pending',
        ]);

        $response->assertOk()
            ->assertJsonPath('transaction.description', 'Baru');

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'description' => 'Baru',
            'status' => 'pending',
        ]);
    }

    public function test_user_cannot_update_or_delete_another_users_transaction(): void
    {
        $other = User::factory()->create();
        $transaction = Transaction::factory()->for($other)->create();

        $this->actingAs($this->user)
            ->putJson(route('transactions.update', $transaction), [
                'description' => 'Coba bajak',
                'type' => 'income',
                'amount' => 1000,
                'date' => now()->format('Y-m-d'),
            ])
            ->assertNotFound();

        $this->actingAs($this->user)
            ->deleteJson(route('transactions.destroy', $transaction))
            ->assertNotFound();

        $this->assertDatabaseHas('transactions', ['id' => $transaction->id]);
    }

    public function test_user_can_delete_their_own_transaction(): void
    {
        $transaction = Transaction::factory()->for($this->user)->create();

        $this->actingAs($this->user)
            ->deleteJson(route('transactions.destroy', $transaction))
            ->assertOk();

        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
    }

    public function test_index_page_only_shows_the_users_own_transactions(): void
    {
        Transaction::factory()->for($this->user)->create([
            'description' => 'Data milik sendiri',
        ]);
        Transaction::factory()->for(User::factory()->create())->create([
            'description' => 'Data milik orang lain',
        ]);

        $response = $this->actingAs($this->user)->get(route('transactions.index'));

        $response->assertOk()
            ->assertSee('Data milik sendiri')
            ->assertDontSee('Data milik orang lain');
    }
}
