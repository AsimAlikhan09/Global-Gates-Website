<?php

namespace App\Services;

use App\Enums\ConsultationMode;
use App\Enums\ConsultationStatus;
use App\Enums\LeadStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\Admin\UpdateConsultationRequest;
use App\Jobs\SendBookingConfirmationJob;
use App\Models\Consultation;
use App\Models\Lead;
use App\Models\Program;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * The consultation slots offered each working day.
     *
     * @var array<int, string>
     */
    public const SLOTS = ['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];

    /**
     * Program options shown on the public booking form.
     *
     * @return array<string, mixed>
     */
    public function options(): array
    {
        return [
            'programs' => Program::query()
                ->active()
                ->select(['id', 'name'])
                ->orderBy('name')
                ->get(),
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
     * Capture the lead and book their consultation slot, then queue the confirmation.
     */
    public function book(StoreBookingRequest $request): Consultation
    {
        $consultation = DB::transaction(function () use ($request) {
            $lead = Lead::query()->create([
                'name' => $request->validated('name'),
                'phone' => $request->validated('phone'),
                'email' => $request->validated('email'),
                'program_id' => $request->validated('program_id'),
                'status' => LeadStatus::New,
                'source' => 'booking',
                'answers' => ['message' => $request->validated('message')],
            ]);

            return Consultation::query()->create([
                'lead_id' => $lead->id,
                'slot_at' => $request->validated('slot_at'),
                'mode' => $request->validated('mode'),
            ]);
        });

        dispatch(new SendBookingConfirmationJob($consultation));

        return $consultation;
    }

    /**
     * Move a consultation through its lifecycle.
     */
    public function updateStatus(UpdateConsultationRequest $request, Consultation $consultation): Consultation
    {
        $consultation->update($request->validated());

        return $consultation;
    }
}
