<?php

namespace App\Repositories\Eloquent;

use App\Models\Application;
use App\Repositories\Contracts\ApplicationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ApplicationRepository extends BaseRepository implements ApplicationRepositoryInterface
{
    public function __construct(Application $model)
    {
        parent::__construct($model);
    }

    public function getByAnnouncement(int $announcementId): LengthAwarePaginator
    {
        return $this->model->where('job_announcement_id', $announcementId)
            ->with('candidate')
            ->latest()
            ->paginate(15);
    }

    public function getByCandidate(int $candidateId): LengthAwarePaginator
    {
        return $this->model->where('candidate_id', $candidateId)
            ->with('jobAnnouncement')
            ->latest()
            ->paginate(15);
    }

    public function getByStatus(string $status): Collection
    {
        return $this->model->where('status', $status)->get();
    }
}
