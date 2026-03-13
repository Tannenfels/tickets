<?php

namespace App\Services;

use App\Enums\TicketStatusEnum;
use App\Exceptions\TicketStatusException;
use App\Models\Ticket;
use Carbon\Carbon;

class EditTicketService extends Service
{
    protected Ticket $ticket;
    public function __construct(protected int $id, protected string $status)
    {
        $this->ticket = Ticket::query()->findOrFail($this->id);
    }

    /**
     * @throws \Throwable
     * @throws TicketStatusException
     */
    public function handle(): true
    {
        if (!in_array($this->ticket, TicketStatusEnum::values())) {
            throw new TicketStatusException('Unknown ticket status: ' . $this->status);
        }

        $this->ticket->status = $this->status;
        $this->ticket->manager_response_at = Carbon::now()->toDateTimeString();
        $this->ticket->saveOrFail();

        return true;
    }
}
