<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Services\OutcomeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OutcomeController extends Controller
{
    public function __construct(
        private readonly OutcomeService $service
    ) {}

    public function index(): View
    {
        $outcomes = $this->service->getAllPaginated();
        $statistics = $this->service->getStatistics();

        return view('outcomes.index', compact('outcomes', 'statistics'));
    }

    public function create(): View
    {
        $applications = Application::whereIn('status', ['offered', 'interviewing'])
            ->with('candidate', 'jobAnnouncement', 'offer')
            ->get();

        return view('outcomes.create', compact('applications'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'offer_id' => 'nullable|exists:offers,id',
            'final_status' => 'required|in:hired,rejected,withdrawn',
            'notes' => 'nullable|string',
        ]);

        $this->service->recordOutcome($request->only([
            'application_id', 'offer_id', 'final_status', 'notes',
        ]), $request->user()->id);

        return redirect()->route('outcomes.index')
            ->with('success', 'Outcome recorded successfully.');
    }

    public function show(int $id): View
    {
        $outcome = $this->service->getById($id);

        return view('outcomes.show', compact('outcome'));
    }
}
