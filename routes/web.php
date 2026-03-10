<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\JobAnnouncementController;
use App\Http\Controllers\JobRequirementController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OutcomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Job Requirements (Talab A) - admin, hr
    Route::middleware('role:admin,hr')->group(function () {
        Route::resource('job-requirements', JobRequirementController::class);
        Route::patch('job-requirements/{id}/activate', [JobRequirementController::class, 'activate'])
            ->name('job-requirements.activate');
        Route::patch('job-requirements/{id}/close', [JobRequirementController::class, 'close'])
            ->name('job-requirements.close');
    });

    // Job Announcements (Elon) - admin, hr
    Route::middleware('role:admin,hr')->group(function () {
        Route::resource('announcements', JobAnnouncementController::class);
        Route::patch('announcements/{id}/submit-approval', [JobAnnouncementController::class, 'submitForApproval'])
            ->name('announcements.submit-approval');
    });

    // Approvals (Team Lead) - admin, team_lead
    Route::middleware('role:admin,team_lead')->group(function () {
        Route::get('approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::get('approvals/{id}', [ApprovalController::class, 'show'])->name('approvals.show');
        Route::patch('approvals/{id}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
        Route::patch('approvals/{id}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');
    });

    // Applications - all authenticated users
    Route::get('applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::post('announcements/{announcement}/apply', [ApplicationController::class, 'apply'])
        ->middleware('role:candidate')
        ->name('applications.apply');

    // Interviews (Suxbat) - admin, hr, team_lead
    Route::middleware('role:admin,hr,team_lead')->group(function () {
        Route::get('interviews', [InterviewController::class, 'index'])->name('interviews.index');
        Route::get('interviews/create', [InterviewController::class, 'create'])->name('interviews.create');
        Route::post('interviews', [InterviewController::class, 'store'])->name('interviews.store');
        Route::get('interviews/{id}', [InterviewController::class, 'show'])->name('interviews.show');
        Route::patch('interviews/{id}/complete', [InterviewController::class, 'complete'])->name('interviews.complete');
        Route::patch('interviews/{id}/cancel', [InterviewController::class, 'cancel'])->name('interviews.cancel');
    });

    // Offers (Taklif) - admin, hr
    Route::middleware('role:admin,hr')->group(function () {
        Route::get('offers', [OfferController::class, 'index'])->name('offers.index');
        Route::get('offers/create', [OfferController::class, 'create'])->name('offers.create');
        Route::post('offers', [OfferController::class, 'store'])->name('offers.store');
        Route::get('offers/{id}', [OfferController::class, 'show'])->name('offers.show');
        Route::patch('offers/{id}/accept', [OfferController::class, 'accept'])->name('offers.accept');
        Route::patch('offers/{id}/reject', [OfferController::class, 'reject'])->name('offers.reject');
    });

    // Outcomes (Chiqish) - admin, hr
    Route::middleware('role:admin,hr')->group(function () {
        Route::get('outcomes', [OutcomeController::class, 'index'])->name('outcomes.index');
        Route::get('outcomes/create', [OutcomeController::class, 'create'])->name('outcomes.create');
        Route::post('outcomes', [OutcomeController::class, 'store'])->name('outcomes.store');
        Route::get('outcomes/{id}', [OutcomeController::class, 'show'])->name('outcomes.show');
    });
});

require __DIR__.'/auth.php';
