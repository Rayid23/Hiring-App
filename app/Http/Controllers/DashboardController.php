<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Approval;
use App\Models\Interview;
use App\Models\JobAnnouncement;
use App\Models\JobRequirement;
use App\Models\Offer;
use App\Models\Outcome;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'requirements' => JobRequirement::count(),
            'active_requirements' => JobRequirement::where('status', 'active')->count(),
            'announcements' => JobAnnouncement::count(),
            'published_announcements' => JobAnnouncement::where('status', 'published')->count(),
            'pending_approvals' => Approval::where('status', 'pending')->count(),
            'total_applications' => Application::count(),
            'scheduled_interviews' => Interview::where('status', 'scheduled')->count(),
            'pending_offers' => Offer::where('status', 'pending')->count(),
            'hired' => Outcome::where('final_status', 'hired')->count(),
            'rejected' => Outcome::where('final_status', 'rejected')->count(),
        ];

        $recentApplications = Application::with(['candidate', 'jobAnnouncement'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentApplications'));
    }
}
