<?php

namespace Database\Factories;

use App\Enums\TicketStatus;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'customer_id' => Customer::factory(),
            'customer_id' => Customer::inRandomOrder()->first()->id,
            'subject' => fake()->sentence(),
            'message' => fake()->paragraph(),
            'status' => fake()->randomElement(TicketStatus::cases()),
            'answered_at' => null,
            'created_at' => now()->subDays(rand(0, 60)),
        ];
    }
}
