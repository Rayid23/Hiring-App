<?php

namespace App\Services;

use App\Models\Approval;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ApprovalService
{
    public function getPendingApprovals(): LengthAwarePaginator
    {
        return Approval::where('status', 'pending')
            ->with(['jobAnnouncement.jobRequirement', 'approver'])
            ->latest()
            ->paginate(15);
    }

    public function getAllPaginated(): LengthAwarePaginator
    {
        return Approval::with(['jobAnnouncement', 'approver'])
            ->latest()
            ->paginate(15);
    }

    public function getById(int $id): Approval
    {
        return Approval::with(['jobAnnouncement.jobRequirement', 'approver'])->findOrFail($id);
    }

    public function approve(int $id, int $approverId, ?string $comments = null): Approval
    {
        $approval = Approval::findOrFail($id);

        $approval->update([
            'status' => 'approved',
            'approver_id' => $approverId,
            'comments' => $comments,
            'decided_at' => now(),
        ]);

        // Auto-publish the announcement upon approval
        $approval->jobAnnouncement->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return $approval->fresh();
    }

    public function reject(int $id, int $approverId, ?string $comments = null): Approval
    {
        $approval = Approval::findOrFail($id);

        $approval->update([
            'status' => 'rejected',
            'approver_id' => $approverId,
            'comments' => $comments,
            'decided_at' => now(),
        ]);

        // Set announcement back to draft
        $approval->jobAnnouncement->update(['status' => 'draft']);

        return $approval->fresh();
    }
}
