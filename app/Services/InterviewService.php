<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Interview;
use Illuminate\Pagination\LengthAwarePaginator;

class InterviewService
{
    public function getAllPaginated(): LengthAwarePaginator
    {
        return Interview::with(['application.candidate', 'application.jobAnnouncement', 'interviewer'])
            ->latest('scheduled_at')
            ->paginate(15);
    }

    public function getById(int $id): Interview
    {
        return Interview::with(['application.candidate', 'application.jobAnnouncement', 'interviewer'])
            ->findOrFail($id);
    }

    public function schedule(array $data): Interview
    {
        // Update application status to interviewing
        $application = Application::findOrFail($data['application_id']);
        $application->update(['status' => 'interviewing']);

        return Interview::create(array_merge($data, ['status' => 'scheduled']));
    }

    public function complete(int $id, string $feedback, int $rating): Interview
    {
        $interview = Interview::findOrFail($id);

        $interview->update([
            'feedback' => $feedback,
            'rating' => $rating,
            'status' => 'completed',
        ]);

        return $interview->fresh();
    }

    public function cancel(int $id): Interview
    {
        $interview = Interview::findOrFail($id);
        $interview->update(['status' => 'cancelled']);

        return $interview->fresh();
    }
}
