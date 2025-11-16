<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::all();

        if ($customers->isEmpty()) {
            $this->command->info('No customers found, skipping ticket seeding.');

            return;
        }

        foreach ($customers as $customer) {
            Ticket::factory(rand(1, 3))->create([
                'customer_id' => $customer->id,
            ]);
        }
    }
}
