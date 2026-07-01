<?php

namespace Database\Factories;

use App\Models\LifetimeTire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LifetimeTire>
 */
class LifetimeTireFactory extends Factory
{
    protected $model = LifetimeTire::class;

    public function definition(): array
    {
        $planLifetime = $this->faker->numberBetween(600, 1100);
        $actualLifetime = max(120, $planLifetime - $this->faker->numberBetween(0, 220));
        $remainingTread = $this->faker->numberBetween(10, 80);
        $treadUsed = max(20, 100 - $remainingTread);
        $tur = round(min(100, max(0, $remainingTread + $this->faker->numberBetween(-12, 12))), 2);
        $totalCost = $this->faker->numberBetween(18000000, 45000000);
        $remainingValue = round($totalCost * 0.35, 2);

        return [
            'Unit' => $this->faker->randomElement(['HD-401', 'HD-402', 'HD-403', 'HD-404', 'HD-405', 'HD-406']),
            'Posisi' => $this->faker->randomElement(['Front Left', 'Front Right', 'Rear Left', 'Rear Right']),
            'KM Install' => $this->faker->numberBetween(15000, 65000),
            'Serial Number' => strtoupper($this->faker->bothify('TR-####')),
            'Merk' => $this->faker->randomElement(['Bridgestone', 'Goodyear', 'Michelin', 'Hankook', 'Continental', 'Dunlop']),
            'Size' => $this->faker->randomElement(['26.5R25', '29.5R29', '24.00-35', '18.00R25', '23.5R25']),
            'Pattern' => $this->faker->randomElement(['E-3', 'L-5', 'G2', 'MPT', 'Rocky']),
            'Plan Life Time' => $planLifetime,
            'Actual Life Time' => $actualLifetime,
            'Total Cost' => $totalCost,
            'Plan Cost/Hours' => $this->faker->numberBetween(1800, 3200),
            'Actual Cost/Hours' => $this->faker->numberBetween(1400, 3100),
            'Original Tread' => $this->faker->numberBetween(55, 95),
            'Original Tread Cost' => $this->faker->numberBetween(9000000, 24000000),
            'Remaining Tread' => $remainingTread,
            'Tread Used' => $treadUsed,
            'Remaining Value' => $remainingValue,
            'TUR %' => $tur,
            'created_at' => $this->faker->dateTimeBetween('-3 years', 'now'),
            'updated_at' => now(),
        ];
    }
}
