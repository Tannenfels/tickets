<?php

namespace App\Http\Controllers\Api;

use App\Dto\CreateTicketDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\TicketRequest;
use App\Services\CreateTicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;

class TicketController extends Controller
{
    /**
     * @throws \Throwable
     * @throws FileIsTooBig
     * @throws FileDoesNotExist
     */
    public function create(TicketRequest $request)
    {
        $data = $request->validated();
        $dto = new CreateTicketDto($data['name'], $data['topic'], $data['text'], $data['email'], $data['phone'], $data['file'] ?? null);
        $service = new CreateTicketService($dto);
        $service->handle();

        return new JsonResponse(['status' => 'OK']);
    }

    public function statistics()
    {

    }
}
