<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Repositories\TicketRepository;
use Illuminate\Http\UploadedFile;

class TicketService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected TicketRepository $ticketRepository
    ) {}

    public function createTicket(array $data, array $files): Ticket
    {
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
}
