<?php

namespace Database\Factories;

use App\Models\Tire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tire>
 */
class TireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['active', 'repair', 'scrap'];
        $conditions = ['good', 'fair', 'bad'];
        $usageDays = $this->faker->numberBetween(30, 1095);
        $actualLifetimeHours = $usageDays * $this->faker->numberBetween(8, 16);

        return [
            'unit' => $this->faker->randomElement(['HD785-7', 'HD785-8', 'HD785-9', 'HD785-10', 'HD785-11', 'HD785-12']),
            'position' => $this->faker->randomElement(['FL', 'FR', 'RL', 'RR']),
            'serial_number' => strtoupper($this->faker->bothify('TR-####??')),
            'brand' => $this->faker->randomElement(['Bridgestone', 'Michelin', 'Goodyear', 'Yokohama', 'Triangle']),
            'size' => $this->faker->randomElement(['24.00R35', '26.5R25', '29.5R29', '18.00R25', '23.5R25']),
            'pattern' => $this->faker->randomElement(['VJT', 'XHA2', 'RT-3D', 'RB31', 'TB958S']),
            'status' => $this->faker->randomElement($statuses),
            'install_date' => $this->faker->dateTimeBetween('-3 years', 'now'),
            'actual_lifetime_hours' => $actualLifetimeHours,
            'total_cost' => $this->faker->numberBetween(18000000, 45000000),
            'condition' => $this->faker->randomElement($conditions),
            'usage_days' => $usageDays,
        ];
    }
}
