<?php

namespace App\Services;

use App\Models\Ticket;
use App\Services\Service;
use Carbon\Carbon;

class GetTicketStatService extends Service
{
    public function __construct(protected readonly ?Carbon $start = null)
    {
    }

    public function handle()
    {
        $stats = Ticket::query();

        if (!empty($this->start)) {
            $stats->perPeriod($this->start->toDateTimeString());
        }

        return $stats->get();
    }
}
