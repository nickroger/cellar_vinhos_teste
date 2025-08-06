<?php

namespace App\Repositories\Contracts;

use App\DTO\Categories\CreateCategoryDTO;
use App\DTO\Categories\UpdateCategoryDTO;
use stdClass;

interface CategoryRepositoryInterface
{
    public function paginate(int $page = 1, int $totalPerPage = 15, string $filter = null): PaginationInterface;
    public function getAll(): array;
    public function getAllUser(): array;
    public function findOne(string $id): stdClass|null;
    public function delete(string $id): void;
    public function new(CreateCategoryDTO $dto): stdClass;
    public function update(UpdateCategoryDTO $dto): stdClass|null;
}
