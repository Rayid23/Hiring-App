<?php

namespace App\Repositories\Eloquent;

use App\Models\JobRequirement;
use App\Repositories\Contracts\JobRequirementRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class JobRequirementRepository extends BaseRepository implements JobRequirementRepositoryInterface
{
    public function __construct(JobRequirement $model)
    {
        parent::__construct($model);
    }

    public function getByStatus(string $status): LengthAwarePaginator
    {
        return $this->model->where('status', $status)->latest()->paginate(15);
    }

    public function getActiveRequirements(): LengthAwarePaginator
    {
        return $this->model->where('status', 'active')->latest()->paginate(15);
    }
}
