<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewSchoolRequestRequest;
use App\Models\SchoolRequest;
use App\Services\DailyQuotaService;
use App\Services\GeneralTicketPriceCalculator;
use App\Services\SchoolRequestReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ManagementSchoolRequestController extends Controller
{
    public function index(): View
    {
        return view('management.school-requests.index', [
            'schoolRequests' => SchoolRequest::query()
                ->with(['user', 'product'])
                ->latest()
                ->paginate(15),
        ]);
    }

    public function show(SchoolRequest $schoolRequest): View
    {
        return view('management.school-requests.show', [
            'schoolRequest' => $schoolRequest->load([
                'user',
                'product',
                'order',
                'logs.changedBy',
            ]),
        ]);
    }

    public function review(
        ReviewSchoolRequestRequest $request,
        SchoolRequest $schoolRequest,
        SchoolRequestReviewService $reviews,
        DailyQuotaService $quotas,
        GeneralTicketPriceCalculator $prices,
    ): RedirectResponse {
        $validated = $request->validated();
        $order = $reviews->review(
            $schoolRequest,
            (int) $request->user()->getKey(),
            $validated['status'],
            $validated['note'] ?? null,
            $quotas,
            $prices,
        );

        return redirect()->route('management.school-requests.show', $schoolRequest)
            ->with('review_result', $validated['status'])
            ->with('approved_order_id', $order?->getKey());
    }
}
