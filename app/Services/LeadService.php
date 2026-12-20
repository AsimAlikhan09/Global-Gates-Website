<?php

namespace App\Services;

use App\DataTables\LeadDataTable;
use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Http\Requests\Admin\StoreLeadNoteRequest;
use App\Http\Requests\Admin\StoreLeadRequest;
use App\Http\Requests\Admin\UpdateLeadRequest;
use App\Jobs\NotifyAdminOfLeadJob;
use App\Models\ActivityLog;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\Package;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadService
{
    public function __construct(private ActivityService $activity, private ServiceService $services) {}

    /**
     * Choices for the leads table filters and the lead form.
     *
     * @return array<string, mixed>
     */
    public function filterOptions(): array
    {
        return [
            'services' => $this->services->options(),
            'programs' => Program::query()->select(['id', 'name'])->orderBy('name')->get(),
            'users' => User::query()->select(['id', 'name'])->orderBy('name')->get(),
            'sources' => LeadSource::LABELS,
        ];
    }

    /**
     * Leads waiting at each pipeline stop.
     */
    public function counts(): SupportCollection
    {
        return Lead::query()
            ->selectRaw('leads.status, COUNT(*) as total')
            ->groupBy('leads.status')
            ->toBase()
            ->pluck('total', 'status');
    }

    /**
     * Every enquiry from the website comes through here, whichever form it used.
     *
     * @param  array<string, mixed>  $data
     */
    public function capture(array $data, LeadSource $source): Lead
    {
        $lead = Lead::query()->create([
            'status' => LeadStatus::New,
            'source' => $source->value,
        ] + $this->withService($data));

        // Right after the response, so the office is told even where no queue worker runs.
        NotifyAdminOfLeadJob::dispatchAfterResponse($lead);

        return $lead;
    }

    /**
     * A client added by the office: phone call, walk-in or referral.
     */
    public function create(StoreLeadRequest $request): Lead
    {
        $lead = Lead::query()->create($this->withService(
            $request->safe()->except('message')
                + ['answers' => $request->filled('message') ? ['message' => $request->validated('message')] : null]
        ));

        $this->activity->log('lead.created', $lead, ['name' => $lead->name]);

        return $lead;
    }

    /**
     * A lead with everything the detail page shows.
     */
    public function detail(Lead $lead): Lead
    {
        return $lead->load([
            'program:id,name,country_id',
            'program.country:id,flag',
            'service:id,name,slug,scene',
            'package:id,name,price,currency',
            'caseFile:id,lead_id,case_code',
            'assignee:id,name',
            'notes.user:id,name',
            'consultations:id,lead_id,slot_at,mode,status',
        ]);
    }

    /**
     * Other enquiries from the same phone number, however it was typed.
     */
    public function sameClient(Lead $lead): Collection
    {
        return Lead::query()
            ->leftJoin('services', 'services.id', '=', 'leads.service_id')
            ->where('leads.phone_key', $lead->phone_key)
            ->whereKeyNot($lead->id)
            ->latest('leads.id')
            ->limit(5)
            ->get(['leads.id', 'leads.name', 'leads.source', 'leads.status', 'leads.created_at', 'services.name as service_name']);
    }

    /**
     * Who moved or changed this lead, newest first.
     */
    public function history(Lead $lead): Collection
    {
        return ActivityLog::query()
            ->leftJoin('users', 'users.id', '=', 'activity_logs.user_id')
            ->where('activity_logs.subject_type', $lead->getMorphClass())
            ->where('activity_logs.subject_id', $lead->id)
            ->latest('activity_logs.id')
            ->limit(8)
            ->get(['activity_logs.id', 'activity_logs.action', 'activity_logs.changes', 'activity_logs.created_at', 'users.name as user_name']);
    }

    /**
     * Move a lead through the pipeline, reassign it or correct its details.
     */
    public function update(UpdateLeadRequest $request, Lead $lead): Lead
    {
        $from = $lead->status->value;

        $lead->update($request->validated());

        $this->activity->log('lead.updated', $lead, [
            'from' => $from,
            'status' => $lead->status->value,
            'assigned_to' => $lead->assigned_to,
        ]);

        return $lead;
    }

    public function archive(Lead $lead): void
    {
        if ($lead->caseFile()->exists()) {
            throw ValidationException::withMessages(['lead' => 'This client has a case file, so the lead cannot be archived.']);
        }

        $lead->delete();

        $this->activity->log('lead.archived', $lead, ['name' => $lead->name]);
    }

    /**
     * Append a note, with an optional follow-up date, to a lead.
     */
    public function addNote(StoreLeadNoteRequest $request, Lead $lead): LeadNote
    {
        return $lead->notes()->create([
            'user_id' => $request->user()->id,
            'note' => $request->validated('note'),
            'follow_up_at' => $request->validated('follow_up_at'),
        ]);
    }

    /**
     * Tick a follow-up off, so it leaves the dashboard.
     */
    public function completeNote(LeadNote $note): void
    {
        $note->update(['completed_at' => now()]);
    }

    /**
     * The filtered leads as a spreadsheet file, streamed row by row.
     */
    public function export(Request $request, LeadDataTable $table): StreamedResponse
    {
        return response()->streamDownload(function () use ($request, $table) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['ID', 'Name', 'Phone', 'Email', 'Service', 'Package', 'Programme', 'Status', 'Score', 'Source', 'Assigned to', 'Arrived'], escape: '');

            // Writing a file line by line is the one job here SQL cannot do.
            foreach ($table->query($request)->latest('leads.id')->cursor() as $lead) {
                fputcsv($file, [
                    $lead->id, $this->cell($lead->name), $this->cell($lead->phone), $this->cell($lead->email),
                    $this->cell($lead->service_name), $this->cell($lead->package_name), $this->cell($lead->program_name),
                    $lead->status->value, $lead->score, $lead->source, $this->cell($lead->assignee_name),
                    $lead->created_at->format('Y-m-d H:i'),
                ], escape: '');
            }

            fclose($file);
        }, 'leads-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Visitors type these values, so a spreadsheet must never read one as a formula.
     */
    private function cell(?string $value): string
    {
        return preg_match('/^[=@\t\r]|^[+-](?![\d\s().-]+$)/', (string) $value) ? "'".$value : (string) $value;
    }

    /**
     * Works the service out from the package or programme when none was chosen.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withService(array $data): array
    {
        $data['service_id'] = $data['service_id']
            ?? Package::query()->whereKey($data['package_id'] ?? null)->value('service_id')
            ?? Program::query()->whereKey($data['program_id'] ?? null)->value('service_id');

        return $data;
    }
}
