<?php

namespace App\Repositories\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface JobRequirementRepositoryInterface extends BaseRepositoryInterface
{
    public function getByStatus(string $status): LengthAwarePaginator;

    public function getActiveRequirements(): LengthAwarePaginator;
}
