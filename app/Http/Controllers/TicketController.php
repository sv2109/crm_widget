<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Http\Requests\UpdateStatusTicketRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private readonly TicketService $ticketService,
    ) {}

    public function show(Ticket $ticket): View
    {
        $ticket->load('customer', 'media');

        $statuses = TicketStatus::cases();

        return view('tickets.show', compact('ticket', 'statuses'));
    }

    public function updateStatus(UpdateStatusTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $status = $request->validated('status');

        $this->ticketService->updateTicketStatus($ticket, TicketStatus::from($status));

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Ticket status updated.');
    }
}
