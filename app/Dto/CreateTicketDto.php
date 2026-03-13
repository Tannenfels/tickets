<?php

namespace App\Dto;

use Illuminate\Http\File;

readonly class CreateTicketDto
{

    public function __construct(
        private string $name,
        private string $topic,
        private string $text,
        private string $email,
        private string $phone,
        private ?File  $file = null,
    )
    {
    }

    public function __get(string $name)
    {
        return $this->{$name};
    }
}
