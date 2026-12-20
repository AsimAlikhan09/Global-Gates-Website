<?php

namespace App\Services;

use App\Enums\CaseStatus;
use App\Http\Requests\Admin\StoreCaseRequest;
use App\Http\Requests\Admin\UpdateCaseRequest;
use App\Models\CaseFile;
use App\Models\CaseStage;
use App\Models\Lead;
use App\Models\Program;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class CaseService
{
    public function __construct(private ActivityService $activity) {}

    /**
     * Filter options for the admin cases datatable and create form.
     *
     * @return array<string, mixed>
     */
    public function filterOptions(): array
    {
        return [
            'programs' => Program::query()->select(['id', 'name'])->orderBy('name')->get(),
            'stages' => CaseStage::query()
                ->select(['id', 'program_id', 'name', 'sort_order'])
                ->ordered()
                ->get(),
            'leads' => Lead::query()
                ->select(['id', 'name', 'phone', 'program_id'])
                ->whereDoesntHave('caseFile')
                // A client sent here from their lead page is always in the list.
                ->orderByRaw('CASE WHEN leads.id = ? THEN 0 ELSE 1 END', [request()->integer('lead')])
                ->orderByDesc('leads.id')
                ->limit(50)
                ->get(),
            'statuses' => CaseStatus::cases(),
        ];
    }

    /**
     * The stops this case passes through: shared ones plus its programme's own.
     */
    public function route(CaseFile $caseFile): Collection
    {
        return CaseStage::query()
            ->select(['id', 'program_id', 'name', 'sort_order'])
            ->where(function ($q) use ($caseFile) {
                $q->whereNull('case_stages.program_id')->orWhere('case_stages.program_id', $caseFile->program_id);
            })
            ->ordered()
            ->get();
    }

    /**
     * A case with everything the tracker detail screen shows.
     */
    public function detail(CaseFile $caseFile): CaseFile
    {
        return $caseFile->load([
            'lead:id,name,phone,email',
            'program:id,name,country_id',
            'program.country:id,flag',
            'stage:id,name,client_message,sort_order',
            'updates.stage:id,name',
        ]);
    }

    /**
     * Open a case for a lead.
     */
    public function create(StoreCaseRequest $request): CaseFile
    {
        $caseFile = CaseFile::query()->create([
            'lead_id' => $request->validated('lead_id'),
            'program_id' => $request->validated('program_id'),
            'case_code' => $this->nextCaseCode(),
            'stage_id' => $request->validated('stage_id'),
            'status' => $request->validated('status') ?? CaseStatus::Open,
        ]);

        $caseFile->updates()->create([
            'stage_id' => $caseFile->stage_id,
            'message' => $caseFile->stage()->value('client_message') ?? 'Your case has been opened.',
        ]);

        $this->activity->log('case.opened', $caseFile, ['case_code' => $caseFile->case_code]);

        return $caseFile;
    }

    /**
     * Advance a case's stage/status and write a client-visible update.
     */
    public function update(UpdateCaseRequest $request, CaseFile $caseFile): CaseFile
    {
        $message = $request->validated('message');

        $caseFile->update($request->safe()->only(['stage_id', 'status']));

        if ($message !== null || $caseFile->wasChanged('stage_id')) {
            $caseFile->updates()->create([
                'stage_id' => $caseFile->stage_id,
                'message' => $message
                    ?? $caseFile->stage()->value('client_message')
                    ?? 'Your case has moved to a new stage.',
            ]);
        }

        $this->activity->log('case.updated', $caseFile, [
            'stage_id' => $caseFile->stage_id,
            'status' => $caseFile->status->value,
        ]);

        return $caseFile;
    }

    /**
     * A unique, human-friendly case code.
     */
    private function nextCaseCode(): string
    {
        return 'GG-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
    }
}
