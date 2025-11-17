<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;

class TicketController extends Controller
{
    public function __construct(protected TicketService $ticketService) {}

    public function store(StoreTicketRequest $request): JsonResponse
    {
        $ticket = $this->ticketService->createTicket(
            $request->validated(),
            $request->file('attachments', []));

        return (new TicketResource($ticket))->response()->setStatusCode(201);
    }

    public function statistics(): JsonResponse
    {
        $statistics = $this->ticketService->getStatistics();

        return response()->json([
            'last_day' => $statistics['last_day'],
            'last_week' => $statistics['last_week'],
            'last_month' => $statistics['last_month'],
        ]);
    }
}
