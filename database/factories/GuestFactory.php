<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Guest;

/**
 * @extends Factory<Guest>
 */
class GuestFactory extends Factory
{
    protected $model = Guest::class;

    public function definition(): array
    {
        return [
            "nama" => $this->faker->name(),
            "instansi" => $this->faker->company(),
            "keperluan" => $this->faker->sentence(),
            "created_at" => $this->faker->dateTimeBetween("-1 month", "now"),
            "updated_at" => now(),
        ];
    }
}
