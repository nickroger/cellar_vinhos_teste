<?php

namespace App\DTO\Tickets;

use App\Enums\TicketStatus;
use App\Http\Requests\StoreUpdateTicketRequest;

class CreateTicketDTO
{
    public function __construct(
        public string $title,
        public string $description,
        public string $category_id,
        public TicketStatus $status,
        public string $created_by
    ) {}
    public static function makeFromRequest(StoreUpdateTicketRequest $request): self
    {
        return new  self(
            $request->title,
            $request->description,
            $request->category_id,
            TicketStatus::o,
            $request->created_by
        );
    }
}
