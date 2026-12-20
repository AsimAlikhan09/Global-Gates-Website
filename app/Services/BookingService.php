<?php

namespace App\Services;

use App\Enums\ConsultationMode;
use App\Enums\ConsultationStatus;
use App\Enums\LeadSource;
use App\Http\Requests\Admin\UpdateConsultationRequest;
use App\Http\Requests\BookedSlotsRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Jobs\SendBookingConfirmationJob;
use App\Models\Consultation;
use App\Models\Program;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * The consultation slots offered each working day.
     *
     * @var array<int, string>
     */
    public const SLOTS = ['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];

    public function __construct(private LeadService $leads, private ServiceService $services, private ActivityService $activity) {}

    /**
     * Slots are office times, while the application clock runs in UTC.
     */
    public static function officeNow(): Carbon
    {
        return now('Asia/Karachi');
    }

    /**
     * Everything the public booking form offers.
     *
     * @return array<string, mixed>
     */
    public function options(): array
    {
        return [
            'services' => $this->services->catalogue(),
            'programs' => Program::query()->active()->select(['id', 'name'])->orderBy('name')->get(),
            'slots' => self::SLOTS,
            'modes' => ConsultationMode::cases(),
        ];
    }

    /**
     * Filter options for the admin consultations datatable.
     *
     * @return array<string, mixed>
     */
    public function filterOptions(): array
    {
        return [
            'modes' => ConsultationMode::cases(),
            'statuses' => ConsultationStatus::cases(),
        ];
    }

    /**
     * Times already taken on a day, so the form can grey them out.
     */
    public function takenSlots(BookedSlotsRequest $request): Collection
    {
        return $this->held($request->validated('mode'))
            ->whereDate('consultations.slot_at', $request->validated('date'))
            ->selectRaw('SUBSTR(consultations.slot_at, 12, 5) as time')
            ->toBase()
            ->pluck('time');
    }

    /**
     * Capture the lead and book their consultation slot, then confirm it.
     */
    public function book(StoreBookingRequest $request): Consultation
    {
        // Two people pressing "book" together: the second waits here, then finds the slot taken.
        $consultation = Cache::lock('slot.'.$request->validated('mode').'.'.$request->validated('slot_at'), 10)
            ->block(5, fn () => DB::transaction(fn () => $this->reserve($request)));

        SendBookingConfirmationJob::dispatchAfterResponse($consultation);

        return $consultation;
    }

    /**
     * Move a consultation through its lifecycle.
     */
    public function updateStatus(UpdateConsultationRequest $request, Consultation $consultation): Consultation
    {
        $consultation->update($request->validated());

        $this->activity->log('consultation.updated', $consultation, ['status' => $consultation->status->value]);

        return $consultation;
    }

    private function reserve(StoreBookingRequest $request): Consultation
    {
        if ($this->held($request->validated('mode'))->where('consultations.slot_at', $request->validated('slot_at'))->exists()) {
            throw ValidationException::withMessages(['slot_at' => __('site.slot_taken')]);
        }

        $lead = $this->leads->capture(
            $request->safe()->only(['name', 'phone', 'email', 'service_id', 'package_id', 'program_id', 'utm_source', 'utm_medium', 'utm_campaign'])
                + ['answers' => $request->filled('message') ? ['message' => $request->validated('message')] : null],
            LeadSource::Booking,
        );

        return Consultation::query()->create([
            'lead_id' => $lead->id,
            'slot_at' => $request->validated('slot_at'),
            'mode' => $request->validated('mode'),
        ]);
    }

    /**
     * Bookings that still hold their slot.
     */
    private function held(string $mode): Builder
    {
        return Consultation::query()
            ->where('consultations.mode', $mode)
            ->whereNot('consultations.status', ConsultationStatus::Cancelled);
    }
}
