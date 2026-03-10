<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\JobAnnouncement;
use App\Repositories\Contracts\JobAnnouncementRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class AnnouncementService
{
    public function __construct(
        private readonly JobAnnouncementRepositoryInterface $repository
    ) {}

    public function getAllPaginated(): LengthAwarePaginator
    {
        return $this->repository->paginate(15);
    }

    public function getPublished(): LengthAwarePaginator
    {
        return $this->repository->getPublished();
    }

    public function getPendingApproval(): LengthAwarePaginator
    {
        return $this->repository->getPendingApproval();
    }

    public function getById(int $id): JobAnnouncement
    {
        return $this->repository->findOrFail($id);
    }

    public function create(array $data, int $userId): JobAnnouncement
    {
        $data['published_by'] = $userId;
        $data['status'] = 'draft';

        return $this->repository->create($data);
    }

    public function update(int $id, array $data): JobAnnouncement
    {
        return $this->repository->update($id, $data);
    }

    public function submitForApproval(int $id): JobAnnouncement
    {
        $announcement = $this->repository->findOrFail($id);

        $announcement->update(['status' => 'pending_approval']);

        // Create a pending approval record
        Approval::create([
            'job_announcement_id' => $announcement->id,
            'approver_id' => $announcement->published_by, // Will be reassigned by team lead
            'status' => 'pending',
        ]);

        return $announcement->fresh();
    }

    public function publish(int $id): JobAnnouncement
    {
        return $this->repository->update($id, [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function close(int $id): JobAnnouncement
    {
        return $this->repository->update($id, ['status' => 'closed']);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
