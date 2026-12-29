<?php

namespace Database\Factories;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => '+237 690 00 00 00',
            'email' => fake()->safeEmail(),
            'brand_model' => 'Toyota Hilux',
            'year' => 2018,
            'plate' => 'LT 123 AB',
            'service' => 'freinage',
            'preferred_date' => now()->addDays(3)->toDateString(),
            'preferred_period' => 'morning',
            'message' => 'Bruit au freinage.',
        ];
    }
}
