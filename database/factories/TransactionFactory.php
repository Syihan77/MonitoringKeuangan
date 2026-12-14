<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $descriptions = [
            Transaction::TYPE_INCOME => [
                'Penjualan produk',
                'Penerimaan pembayaran klien',
                'Penjualan online',
                'Pendapatan jasa',
            ],
            Transaction::TYPE_EXPENSE => [
                'Pembayaran supplier',
                'Gaji karyawan',
                'Kampanye marketing',
                'Pembelian perlengkapan kantor',
                'Langganan perangkat lunak',
            ],
        ];

        $type = fake()->randomElement([
            Transaction::TYPE_INCOME,
            Transaction::TYPE_EXPENSE,
            Transaction::TYPE_EXPENSE,
        ]);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            'type' => $type,
            'description' => fake()->randomElement($descriptions[$type]),
            'amount' => fake()->randomFloat(2, 50000, 5000000),
            'date' => fake()->dateTimeBetween('-60 days', 'now')->format('Y-m-d'),
            'notes' => fake()->optional()->sentence(),
            'status' => fake()->randomElement([
                Transaction::STATUS_COMPLETED,
                Transaction::STATUS_COMPLETED,
                Transaction::STATUS_COMPLETED,
                Transaction::STATUS_PENDING,
            ]),
        ];
    }

    public function income(): static
    {
        return $this->state(fn () => ['type' => Transaction::TYPE_INCOME]);
    }

    public function expense(): static
    {
        return $this->state(fn () => ['type' => Transaction::TYPE_EXPENSE]);
    }
}
