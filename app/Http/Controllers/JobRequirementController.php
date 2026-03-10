<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobRequirementRequest;
use App\Services\JobRequirementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobRequirementController extends Controller
{
    public function __construct(
        private readonly JobRequirementService $service
    ) {}

    public function index(): View
    {
        $requirements = $this->service->getAllPaginated();

        return view('job-requirements.index', compact('requirements'));
    }

    public function create(): View
    {
        return view('job-requirements.create');
    }

    public function store(JobRequirementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Convert comma-separated skills to array
        if (! empty($data['skills_required'])) {
            $data['skills_required'] = array_map('trim', explode(',', $data['skills_required']));
        }

        $this->service->create($data, $request->user()->id);

        return redirect()->route('job-requirements.index')
            ->with('success', 'Job requirement created successfully.');
    }

    public function show(int $id): View
    {
        $requirement = $this->service->getById($id);
        $requirement->load(['creator', 'announcements']);

        return view('job-requirements.show', compact('requirement'));
    }

    public function edit(int $id): View
    {
        $requirement = $this->service->getById($id);

        return view('job-requirements.edit', compact('requirement'));
    }

    public function update(JobRequirementRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();

        if (! empty($data['skills_required'])) {
            $data['skills_required'] = array_map('trim', explode(',', $data['skills_required']));
        }

        $this->service->update($id, $data);

        return redirect()->route('job-requirements.show', $id)
            ->with('success', 'Job requirement updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->service->delete($id);

        return redirect()->route('job-requirements.index')
            ->with('success', 'Job requirement deleted successfully.');
    }

    public function activate(int $id): RedirectResponse
    {
        $this->service->activate($id);

        return redirect()->route('job-requirements.show', $id)
            ->with('success', 'Job requirement activated.');
    }

    public function close(int $id): RedirectResponse
    {
        $this->service->close($id);

        return redirect()->route('job-requirements.show', $id)
            ->with('success', 'Job requirement closed.');
    }
}
