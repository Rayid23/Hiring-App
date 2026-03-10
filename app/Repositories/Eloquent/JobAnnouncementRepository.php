<?php

namespace App\Repositories\Eloquent;

use App\Models\JobAnnouncement;
use App\Repositories\Contracts\JobAnnouncementRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class JobAnnouncementRepository extends BaseRepository implements JobAnnouncementRepositoryInterface
{
    public function __construct(JobAnnouncement $model)
    {
        parent::__construct($model);
    }

    public function getPublished(): LengthAwarePaginator
    {
        return $this->model->where('status', 'published')->latest()->paginate(15);
    }

    public function getPendingApproval(): LengthAwarePaginator
    {
        return $this->model->where('status', 'pending_approval')->latest()->paginate(15);
    }
}
