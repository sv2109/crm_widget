<?php

namespace App\Services;

use App\Contracts\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Str;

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
            ['name' => $data['name'] ?? null, 'phone' => $data['phone'] ?? null]
        );

        $data['customer_id'] = $customer->id;

        $ticket = $this->ticketRepository->create($data);

        // Handle file attachments
        foreach ($files as $file) {
            /** @var UploadedFile $file */
            $ticket->addMedia($file)
                ->usingFileName(Str::uuid().'.'.$file->getClientOriginalExtension())
                ->toMediaCollection('attachments');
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

    public function paginateWithFilters(array $filters): LengthAwarePaginator
    {
        return $this->ticketRepository->paginateWithFilters($filters);
    }
}
