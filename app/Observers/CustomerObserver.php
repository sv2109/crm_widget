<?php

namespace App\Observers;

use App\Models\Customer;

class CustomerObserver
{
    /**
     * Handle the Customer "deleting" event.
     */
    public function deleting(Customer $customer): void
    {
        // Delete all tickets associated with the customer
        // with each to ensure model events are fired
        $customer->tickets()->each->delete();

    }
}
