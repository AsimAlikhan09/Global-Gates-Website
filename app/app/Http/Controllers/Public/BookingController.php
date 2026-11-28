<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private BookingService $booking) {}

    public function create(): View
    {
        return view('public.booking', $this->booking->options());
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $this->booking->book($request);

        return redirect()->route('booking.create')->with('status', 'Your consultation is booked. We will confirm the slot shortly.');
    }
}
