<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobAnnouncementRequest;
use App\Models\JobRequirement;
use App\Services\AnnouncementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobAnnouncementController extends Controller
{
    public function __construct(
        private readonly AnnouncementService $service
    ) {}

    public function index(): View
    {
        $announcements = $this->service->getAllPaginated();

        return view('announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        $requirements = JobRequirement::where('status', 'active')->get();

        return view('announcements.create', compact('requirements'));
    }

    public function store(JobAnnouncementRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request->user()->id);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    public function show(int $id): View
    {
        $announcement = $this->service->getById($id);
        $announcement->load(['jobRequirement', 'publisher', 'approval', 'applications.candidate']);

        return view('announcements.show', compact('announcement'));
    }

    public function edit(int $id): View
    {
        $announcement = $this->service->getById($id);
        $requirements = JobRequirement::where('status', 'active')->get();

        return view('announcements.edit', compact('announcement', 'requirements'));
    }

    public function update(JobAnnouncementRequest $request, int $id): RedirectResponse
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('announcements.show', $id)
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->service->delete($id);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    public function submitForApproval(int $id): RedirectResponse
    {
        $this->service->submitForApproval($id);

        return redirect()->route('announcements.show', $id)
            ->with('success', 'Announcement submitted for approval.');
    }
}
