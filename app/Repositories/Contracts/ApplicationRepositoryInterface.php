<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ApplicationRepositoryInterface extends BaseRepositoryInterface
{
    public function getByAnnouncement(int $announcementId): LengthAwarePaginator;

    public function getByCandidate(int $candidateId): LengthAwarePaginator;

    public function getByStatus(string $status): Collection;
}
