<?php

namespace App\Http\Controllers\Public;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BookedSlotsRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private BookingService $booking) {}

    public function create(): View
    {
        return view('public.booking', $this->booking->options());
    }

    public function slots(BookedSlotsRequest $request): JsonResponse
    {
        return ResponseHelper::success(['taken' => $this->booking->takenSlots($request)]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $this->booking->book($request);

        return ResponseHelper::redirect('booking.create', __('site.booking_done'));
    }
}
