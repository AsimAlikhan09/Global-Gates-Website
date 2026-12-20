<?php

namespace App\Services;

use App\Http\Requests\SendCaseOtpRequest;
use App\Http\Requests\VerifyCaseOtpRequest;
use App\Jobs\SendCaseOtpJob;
use App\Models\CaseFile;
use App\Models\CaseStage;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class CaseTrackerService
{
    /**
     * One-time code lifetime, in minutes.
     */
    public const OTP_TTL = 5;

    /**
     * Issue a fresh one-time code for the case matching the supplied code and phone.
     * Returns null when no case matches, so callers never leak which cases exist.
     */
    public function requestOtp(SendCaseOtpRequest $request): ?CaseFile
    {
        $caseFile = CaseFile::query()
            ->where('cases.case_code', $request->validated('case_code'))
            ->whereHas('lead', function ($query) use ($request) {
                $query->where('leads.phone_key', Lead::phoneKey($request->validated('phone')));
            })
            ->first();

        if ($caseFile === null) {
            return null;
        }

        $code = (string) random_int(100000, 999999);

        $caseFile->otps()->create([
            'code' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::OTP_TTL),
        ]);

        // Sent right after the response: a 5-minute code cannot wait for a queue worker.
        SendCaseOtpJob::dispatchAfterResponse($caseFile, $code);

        return $caseFile;
    }

    /**
     * Verify a one-time code, consuming it on success.
     */
    public function verifyOtp(VerifyCaseOtpRequest $request): ?CaseFile
    {
        $caseFile = CaseFile::query()
            ->where('cases.case_code', $request->validated('case_code'))
            ->first();

        if ($caseFile === null) {
            return null;
        }

        $otp = $caseFile->otps()
            ->whereNull('consumed_at')
            ->where('expires_at', '>=', now())
            ->latest()
            ->first();

        if ($otp === null || ! Hash::check($request->validated('code'), $otp->code)) {
            return null;
        }

        $otp->update(['consumed_at' => now()]);

        return $caseFile;
    }

    /**
     * The case with its stage and full client-visible timeline.
     */
    public function timeline(CaseFile $caseFile): CaseFile
    {
        return $caseFile->load([
            'program:id,name,country_id',
            'program.country:id,flag',
            'stage:id,name,client_message,sort_order',
            'updates.stage:id,name,client_message,sort_order',
            'lead:id,name',
        ]);
    }

    /**
     * Every stage this case passes through, in order.
     */
    public function stages(CaseFile $caseFile): Collection
    {
        return CaseStage::query()
            ->where(function ($q) use ($caseFile) {
                $q->whereNull('case_stages.program_id')
                    ->orWhere('case_stages.program_id', $caseFile->program_id);
            })
            ->orderBy('case_stages.sort_order')
            ->select(['id', 'name', 'sort_order'])
            ->get();
    }
}
