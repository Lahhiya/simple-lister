<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->boolean();
        $jumlah = fake()->numberBetween(1, 1000);
        return [
            'nama' => fake()->name(),
            'status' => $status,
            'jumlah' => $jumlah,
            'progres' => $status == 0 ? $jumlah : fake()->numberBetween(1, $jumlah),
            'pesan' => fake()->sentence(5),
            'tranid' => fake()->regexify('[A-Z]{12}'),
            'is_dummy' => true,
        ];
    }
}