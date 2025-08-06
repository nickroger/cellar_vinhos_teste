<?php

namespace App\Repositories;

use App\DTO\Tickets\CreateTicketDTO;
use App\DTO\Tickets\UpdateTicketDTO;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Category;
use App\Repositories\Contracts\PaginationInterface;
use App\Repositories\Contracts\TicketRepositoryInterface;
use stdClass;

class TicketEloquentORM implements TicketRepositoryInterface
{
    public function __construct(
        protected Ticket $model,
        protected User $modeluser,
        protected Category $modelcategory
    ) {}
    public function paginate(int $page = 1, int $totalPerPage = 15, string $filter = null): PaginationInterface
    {
        $result = $this->model
            ->paginate($totalPerPage, ['*'], 'page', $page);
        return new PaginationPresenter($result);
    }
    public function findOne(string $id): stdClass | null
    {
        $ticket = $this->model->find($id);
        if (!$ticket) {
            return null;
        }
        return (object) $ticket->toArray();
    }
    public function getAll(string $filter = null, string $data_going = null, string $data_back = null): array
    {
        return $this->model
            ->where(function ($query) use ($data_going, $data_back) {
                if ($data_going and $data_back) {
                    $query->whereBetween('going_date', [$data_going, $data_back]);
                    $query->orwhereBetween('back_date', [$data_going, $data_back]);
                }
            })
            ->get()
            ->toArray();
    }
    public function getAllUser(): array
    {
        return $this->modeluser
            ->get()
            ->toArray();
    }
    public function getAllCategories(): array
    {
        return $this->modelcategory
            ->get()
            ->toArray();
    }
    public function delete(string $id): void
    {
        $ticket = $this->model->findOrFail($id);

        $ticket->delete();
    }
    public function new(CreateTicketDTO $dto): stdClass
    {
        $ticket =  $this->model->create((array) $dto);
        return (object) $ticket->toArray();
    }
    public function update(UpdateTicketDTO $dto): stdClass|null
    {
        if (!$ticket = $this->model->find($dto->id)) {
            return null;
        }

        $ticket->update((array) $dto);
        return (object) $ticket->toArray();
    }
}
