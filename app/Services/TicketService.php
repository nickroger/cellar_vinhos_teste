<?php

namespace App\Services;

use App\DTO\Tickets\CreateTicketDTO;
use App\DTO\Tickets\UpdateTicketDTO;
use App\Repositories\Contracts\PaginationInterface;
use App\Repositories\Contracts\TicketRepositoryInterface;
use stdClass;

class TicketService
{
    public function __construct(
        protected TicketRepositoryInterface $repository,
    ) {}

    public function paginate(
        int $page = 1,
        int $totalPerPage = 15
    ): PaginationInterface {
        return $this->repository->paginate(
            page: $page,
            totalPerPage: $totalPerPage,
        );
    }

    public function getAll(string $filter = null, string $data_start = null, string $data_end = null): array
    {
        return $this->repository->getAll($filter, $data_start, $data_end);
    }
    public function getAllUser(string $filter = null): array
    {
        return $this->repository->getAllUser($filter);
    }
    public function getAllCategories(string $filter = null): array
    {
        return $this->repository->getAllCategories($filter);
    }

    public function findOne(string $id): stdClass|null
    {
        return $this->repository->findOne($id);
    }

    public function new(CreateTicketDTO $dto): stdClass
    {
        return $this->repository->new($dto);
    }

    public function update(UpdateTicketDTO $dto): stdClass|null
    {
        return $this->repository->update($dto);
    }

    public function delete(string $id): void
    {
        $this->repository->delete($id);
    }
}
