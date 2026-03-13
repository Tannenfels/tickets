<?php

namespace App\Services;

use App\Dto\CreateTicketDto;
use App\Enums\TicketStatusEnum;
use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;
use Throwable;

class CreateTicketService extends Service
{
    public function __construct(protected CreateTicketDto $dto)
    {
    }

    /**
     * @throws Throwable
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     */
    public function handle(): true
    {
        try {
            $customer = Customer::query()
                ->where('email', '=', $this->dto->email)
                ->where('phone', '=', $this->dto->phone)
                ->firstOrFail();
        } catch (ModelNotFoundException) {
            $customer = new Customer();
            $customer->name = $this->dto->name;
            $customer->phone = $this->dto->phone;
            $customer->email = $this->dto->email;
            $customer->save();
        }
        $ticket = new Ticket();
        if (!empty($this->dto->file)) {
            $ticket->addMedia($this->dto->file->getPath())->toMediaCollection();
        }
        $ticket->customer_id = $customer->id;
        $ticket->topic = $this->dto->topic;
        $ticket->text = $this->dto->text;
        $ticket->status = TicketStatusEnum::NEW->value;
        $ticket->saveOrFail();

        return true;
    }
}
