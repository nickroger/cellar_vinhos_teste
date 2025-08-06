<?php

namespace App\DTO\Tickets;

use App\Enums\TicketStatus;
use App\Http\Requests\StoreUpdateTicketRequest;

class UpdateTicketDTO
{
    public function __construct(
        public string $id,
        public string $title,
        public string $description,
        public string $category_id,
        public TicketStatus $status,
        public string $created_by
    ) {}
    public static function makeFromRequest(StoreUpdateTicketRequest $request, string $id = null): self
    {
        return new  self(
            $id ?? $request->id,
            $request->title,
            $request->description,
            $request->category_id,
            TicketStatus::r,
            $request->created_by
        );
    }
}
