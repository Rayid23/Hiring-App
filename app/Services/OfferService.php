<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Offer;
use Illuminate\Pagination\LengthAwarePaginator;

class OfferService
{
    public function getAllPaginated(): LengthAwarePaginator
    {
        return Offer::with(['application.candidate', 'application.jobAnnouncement', 'offeredBy'])
            ->latest()
            ->paginate(15);
    }

    public function getById(int $id): Offer
    {
        return Offer::with(['application.candidate', 'application.jobAnnouncement', 'offeredBy'])
            ->findOrFail($id);
    }

    public function create(array $data, int $userId): Offer
    {
        $data['offered_by'] = $userId;
        $data['status'] = 'pending';

        // Update application status
        $application = Application::findOrFail($data['application_id']);
        $application->update(['status' => 'offered']);

        return Offer::create($data);
    }

    public function accept(int $id): Offer
    {
        $offer = Offer::findOrFail($id);

        $offer->update([
            'status' => 'accepted',
            'responded_at' => now(),
        ]);

        return $offer->fresh();
    }

    public function reject(int $id): Offer
    {
        $offer = Offer::findOrFail($id);

        $offer->update([
            'status' => 'rejected',
            'responded_at' => now(),
        ]);

        return $offer->fresh();
    }
}
