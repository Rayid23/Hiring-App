<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Outcome;
use Illuminate\Pagination\LengthAwarePaginator;

class OutcomeService
{
    public function getAllPaginated(): LengthAwarePaginator
    {
        return Outcome::with(['application.candidate', 'application.jobAnnouncement', 'offer', 'decidedBy'])
            ->latest()
            ->paginate(15);
    }

    public function getById(int $id): Outcome
    {
        return Outcome::with(['application.candidate', 'application.jobAnnouncement', 'offer', 'decidedBy'])
            ->findOrFail($id);
    }

    public function recordOutcome(array $data, int $userId): Outcome
    {
        $data['decided_by'] = $userId;

        // Update application status
        $application = Application::findOrFail($data['application_id']);
        $newStatus = $data['final_status'] === 'hired' ? 'hired' : 'rejected';
        $application->update(['status' => $newStatus]);

        return Outcome::create($data);
    }

    public function getStatistics(): array
    {
        return [
            'total' => Outcome::count(),
            'hired' => Outcome::where('final_status', 'hired')->count(),
            'rejected' => Outcome::where('final_status', 'rejected')->count(),
            'withdrawn' => Outcome::where('final_status', 'withdrawn')->count(),
        ];
    }
}
