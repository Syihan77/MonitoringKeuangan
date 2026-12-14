<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityFixTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CategorySeeder::class);
    }

    /**
     * F1: reset password mencabut sesi aktif lain milik user.
     */
    public function test_password_reset_revokes_other_sessions_and_new_password_works(): void
    {
        $user = User::factory()->create([
            'password' => 'Password123!',
        ]);

        DB::table('sessions')->insert([
            'id' => Str::random(40),
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'SecurityFixTest',
            'payload' => base64_encode('test-session'),
            'last_activity' => now()->timestamp,
        ]);

        $token = Password::broker()->createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'PasswordBaru123!',
            'password_confirmation' => 'PasswordBaru123!',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'PasswordBaru123!',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    /**
     * F2: nominal raksasa ditolak validasi (bukan HTTP 500), batas atas diterima.
     */
    public function test_amount_above_the_decimal_limit_is_rejected_with_validation_error(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('transactions.store'), [
                'description' => 'Nominal overflow',
                'type' => 'income',
                'amount' => 99999999999999999999,
                'date' => now()->format('Y-m-d'),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('amount');

        $this->assertDatabaseMissing('transactions', ['description' => 'Nominal overflow']);
    }

    public function test_amount_at_the_decimal_limit_is_accepted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('transactions.store'), [
                'description' => 'Nominal batas atas',
                'type' => 'income',
                'amount' => 9999999999999,
                'date' => now()->format('Y-m-d'),
            ])
            ->assertCreated();

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'description' => 'Nominal batas atas',
        ]);
    }

    /**
     * F3: sel CSV yang diawali karakter formula di-escape.
     */
    public function test_csv_export_escapes_formula_injection_cells(): void
    {
        $user = User::factory()->create();

        Transaction::factory()->for($user)->create([
            'description' => '=SUM(A1:A2)',
            'notes' => '@2+2',
            'date' => now()->format('Y-m-d'),
        ]);
        Transaction::factory()->for($user)->create([
            'description' => 'Penjualan biasa',
            'date' => now()->format('Y-m-d'),
        ]);

        $response = $this->actingAs($user)->get(route('reports.export.excel'));
        $response->assertOk();

        $csv = $response->streamedContent();

        $this->assertStringContainsString("'=SUM(A1:A2)", $csv);
        $this->assertStringContainsString("'@2+2", $csv);
        $this->assertStringContainsString('Penjualan biasa', $csv);
        $this->assertStringNotContainsString("\n=SUM(A1:A2)", $csv);
    }

    /**
     * F4: respons lupa password generik untuk email terdaftar dan tidak.
     */
    public function test_forgot_password_response_does_not_reveal_whether_email_exists(): void
    {
        $user = User::factory()->create();

        $known = $this->post(route('password.email'), ['email' => $user->email]);
        $known->assertSessionHasNoErrors();
        $knownMessage = $known->getSession()->pull('status');

        $unknown = $this->post(route('password.email'), ['email' => 'tidakada@example.com']);
        $unknown->assertSessionHasNoErrors();
        $unknownMessage = $unknown->getSession()->pull('status');

        $this->assertNotEmpty($knownMessage);
        $this->assertSame($knownMessage, $unknownMessage);
    }

    /**
     * F6: POST register kena throttle setelah 6 percobaan per menit.
     */
    public function test_register_endpoint_is_throttled(): void
    {
        $lastResponse = null;

        for ($i = 1; $i <= 6; $i++) {
            $lastResponse = $this->post(route('register.store'), [
                'name' => 'Percobaan '.$i,
                'email' => "percobaan{$i}@example.com",
                'password' => 'Password123!',
                'password_confirmation' => 'beda-password',
                'terms' => '1',
            ]);
        }

        $this->assertNotSame(429, $lastResponse->getStatusCode());

        $this->post(route('register.store'), [
            'name' => 'Terlalu cepat',
            'email' => 'terlalu@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'beda-password',
            'terms' => '1',
        ])->assertStatus(429);
    }
}
