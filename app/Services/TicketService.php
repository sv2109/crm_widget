<?php

namespace App\Services;

use App\Contracts\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Http\UploadedFile;

class TicketService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository
    ) {}

    public function createTicket(array $data, array $files): Ticket
    {
        $customer = Customer::firstOrCreate(
            ['email' => $data['email']],
            ['name' => $data['name'], 'phone' => $data['phone']]
        );

        $data['customer_id'] = $customer->id;

        $ticket = $this->ticketRepository->create($data);

        // Handle file attachments
        foreach ($files as $file) {
            /** @var UploadedFile $file */
            $ticket->addMedia($file)->toMediaCollection('attachments');
        }

        return $ticket;
    }

    public function updateTicketStatus(Ticket $ticket, TicketStatus $status): Ticket
    {
        return $this->ticketRepository->updateStatus($ticket, $status);
    }

    public function getStatistics(): array
    {
        return $this->ticketRepository->getStatistics();
    }
}
