<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\TicketStatusException;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\EditTicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class TicketController extends Controller
{
    public function list()
    {
        $tickets = Ticket::all()->sortByDesc('created_at');

        return view('ticket.list', compact('tickets'));
    }

    public function show(int $id)
    {
        $ticket = Ticket::query()->findOrFail($id);

        return view('ticket.show', compact('ticket'));
    }

    public function edit()
    {
        return view('ticket.edit');
    }

    public function update(Request $request): Redirector|RedirectResponse
    {
        try {
            $service = new EditTicketService($request->id, $request->input('status'));
            $service->handle();
        } catch (TicketStatusException $e) {
            abort(400, $e->getMessage());
        }

        return back();
    }
}
