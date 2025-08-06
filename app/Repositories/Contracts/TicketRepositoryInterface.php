<?php

namespace App\Repositories\Contracts;

use App\DTO\Tickets\CreateTicketDTO;
use App\DTO\Tickets\UpdateTicketDTO;
use stdClass;

interface TicketRepositoryInterface
{
    public function paginate(int $page = 1, int $totalPerPage = 15, string $filter = null): PaginationInterface;
    public function getAll(string $filter = null, string $data_start = null, string $data_end = null): array;
    public function getAllUser(): array;
    public function getAllCategories(): array;
    public function findOne(string $id): stdClass|null;
    public function delete(string $id): void;
    public function new(CreateTicketDTO $dto): stdClass;
    public function update(UpdateTicketDTO $dto): stdClass|null;
}
