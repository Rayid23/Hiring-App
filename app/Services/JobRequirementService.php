<?php

namespace App\Services;

use App\Models\JobRequirement;
use App\Repositories\Contracts\JobRequirementRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class JobRequirementService
{
    public function __construct(
        private readonly JobRequirementRepositoryInterface $repository
    ) {}

    public function getAllPaginated(): LengthAwarePaginator
    {
        return $this->repository->paginate(15);
    }

    public function getById(int $id): JobRequirement
    {
        return $this->repository->findOrFail($id);
    }

    public function create(array $data, int $userId): JobRequirement
    {
        $data['created_by'] = $userId;
        $data['status'] = 'draft';

        return $this->repository->create($data);
    }

    public function update(int $id, array $data): JobRequirement
    {
        return $this->repository->update($id, $data);
    }

    public function activate(int $id): JobRequirement
    {
        return $this->repository->update($id, ['status' => 'active']);
    }

    public function close(int $id): JobRequirement
    {
        return $this->repository->update($id, ['status' => 'closed']);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
