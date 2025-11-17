<?php

namespace App\Repositories;

use App\Contracts\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TicketRepository implements TicketRepositoryInterface
{
    public function create(array $data): Ticket
    {
        $ticket = Ticket::create($data);

        return $ticket->fresh();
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

    public function getStatistics(): array
    {
        return [
            'last_day' => Ticket::query()->createdLastDay()->count(),
            'last_week' => Ticket::query()->createdLastWeek()->count(),
            'last_month' => Ticket::query()->createdLastMonth()->count(),
        ];
    }
}
