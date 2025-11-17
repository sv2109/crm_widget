<?php

namespace App\Contracts;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TicketRepositoryInterface
{
    public function create(array $data): Ticket;

    public function findById(int $id): ?Ticket;

    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function updateStatus(Ticket $ticket, TicketStatus $status): Ticket;

    public function getStatistics(): array;
}
