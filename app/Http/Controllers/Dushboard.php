<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Services\TicketService;
use Illuminate\Http\Request;

class Dushboard extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, TicketService $ticketService)
    {
        $tickets = $ticketService->paginateWithFilters($request->all());
        $statuses = TicketStatus::cases();

        return response()->view('dashboard', compact('tickets', 'statuses'));
    }
}
