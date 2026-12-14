<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CategorySeeder::class);
    }

    public function test_authenticated_user_can_view_dashboard_and_reports(): void
    {
        $user = User::factory()->create();
        Transaction::factory()->for($user)->income()->create([
            'description' => 'Penjualan dashboard',
            'amount' => 200000,
            'date' => now()->format('Y-m-d'),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Penjualan dashboard');

        $this->actingAs($user)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Metrik keuangan');
    }

    public function test_reports_period_filter_only_counts_current_month_data(): void
    {
        $user = User::factory()->create();

        Transaction::factory()->for($user)->income()->create([
            'amount' => 50000,
            'date' => now()->format('Y-m-d'),
        ]);
        Transaction::factory()->for($user)->income()->create([
            'amount' => 900000,
            'date' => now()->subMonths(2)->format('Y-m-d'),
        ]);

        $this->actingAs($user)
            ->get(route('reports.index', ['period' => 'this_month']))
            ->assertOk()
            ->assertSee('50.000')
            ->assertDontSee('950.000');
    }

    public function test_user_can_export_report_as_excel(): void
    {
        $user = User::factory()->create();
        Transaction::factory()->for($user)->create(['description' => 'Export test']);

        $response = $this->actingAs($user)->get(route('reports.export.excel'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type') ?? '');
    }

    public function test_user_can_export_report_as_pdf(): void
    {
        $user = User::factory()->create();
        Transaction::factory()->for($user)->create(['description' => 'PDF test']);

        $response = $this->actingAs($user)->get(route('reports.export.pdf'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type') ?? '');
    }
}
