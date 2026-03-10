<?php

namespace App\Http\Controllers;

use App\Http\Requests\OfferRequest;
use App\Models\Application;
use App\Services\OfferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function __construct(
        private readonly OfferService $service
    ) {}

    public function index(): View
    {
        $offers = $this->service->getAllPaginated();

        return view('offers.index', compact('offers'));
    }

    public function create(): View
    {
        $applications = Application::where('status', 'interviewing')
            ->with('candidate', 'jobAnnouncement')
            ->get();

        return view('offers.create', compact('applications'));
    }

    public function store(OfferRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request->user()->id);

        return redirect()->route('offers.index')
            ->with('success', 'Offer created successfully.');
    }

    public function show(int $id): View
    {
        $offer = $this->service->getById($id);

        return view('offers.show', compact('offer'));
    }

    public function accept(int $id): RedirectResponse
    {
        $this->service->accept($id);

        return redirect()->route('offers.show', $id)
            ->with('success', 'Offer accepted.');
    }

    public function reject(int $id): RedirectResponse
    {
        $this->service->reject($id);

        return redirect()->route('offers.show', $id)
            ->with('success', 'Offer rejected.');
    }
}
