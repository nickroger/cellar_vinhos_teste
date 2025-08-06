<?php

namespace App\Repositories;

use App\DTO\Categories\CreateCategoryDTO;
use App\DTO\Categories\UpdateCategoryDTO;
use App\Models\Category;
use App\Models\User;
use App\Repositories\Contracts\PaginationInterface;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use stdClass;

class CategoryEloquentORM implements CategoryRepositoryInterface
{
    public function __construct(
        protected Category $model,
        protected User $modeluser
    ) {}
    public function paginate(int $page = 1, int $totalPerPage = 15, string $filter = null): PaginationInterface
    {
        $result = $this->model
            ->paginate($totalPerPage, ['*'], 'page', $page);
        return new PaginationPresenter($result);
    }
    public function findOne(string $id): stdClass | null
    {
        $category = $this->model->find($id);
        if (!$category) {
            return null;
        }
        return (object) $category->toArray();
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
    public function delete(string $id): void
    {
        $category = $this->model->findOrFail($id);

        $category->delete();
    }
    public function new(CreateCategoryDTO $dto): stdClass
    {
        $category =  $this->model->create((array) $dto);
        return (object) $category->toArray();
    }
    public function update(UpdateCategoryDTO $dto): stdClass|null
    {
        if (!$category = $this->model->find($dto->id)) {
            return null;
        }

        $category->update((array) $dto);
        return (object) $category->toArray();
    }
}
