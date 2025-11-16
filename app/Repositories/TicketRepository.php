<?php

namespace App\Repositories;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TicketRepository
{
    public function create(array $data): Ticket
    {
        return Ticket::create($data);
    }

    public function findById(int $id): ?Ticket
    {
        return Ticket::find($id);
    }

    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return Ticket::query()
            ->with('customer')
            ->filter($filters)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function updateStatus(Ticket $ticket, TicketStatus $status): Ticket
    {
        $ticket->status = $status;
        $ticket->save();

        return $ticket;
    }
}
