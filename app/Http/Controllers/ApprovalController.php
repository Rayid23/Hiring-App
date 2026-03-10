<?php

namespace App\Http\Controllers;

use App\Services\ApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function __construct(
        private readonly ApprovalService $service
    ) {}

    public function index(): View
    {
        $approvals = $this->service->getAllPaginated();

        return view('approvals.index', compact('approvals'));
    }

    public function show(int $id): View
    {
        $approval = $this->service->getById($id);

        return view('approvals.show', compact('approval'));
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $request->validate(['comments' => 'nullable|string']);

        $this->service->approve($id, $request->user()->id, $request->input('comments'));

        return redirect()->route('approvals.index')
            ->with('success', 'Announcement approved and published.');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $request->validate(['comments' => 'required|string']);

        $this->service->reject($id, $request->user()->id, $request->input('comments'));

        return redirect()->route('approvals.index')
            ->with('success', 'Announcement rejected.');
    }
}
