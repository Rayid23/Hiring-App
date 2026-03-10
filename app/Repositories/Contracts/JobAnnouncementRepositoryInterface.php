<?php

namespace App\Repositories\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface JobAnnouncementRepositoryInterface extends BaseRepositoryInterface
{
    public function getPublished(): LengthAwarePaginator;

    public function getPendingApproval(): LengthAwarePaginator;
}
