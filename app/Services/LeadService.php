<?php

namespace App\Services;

use App\Http\Requests\Admin\StoreLeadNoteRequest;
use App\Http\Requests\Admin\UpdateLeadRequest;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\Program;
use App\Models\User;

class LeadService
{
    public function __construct(private ActivityService $activity) {}

    /**
     * Filter options for the leads datatable.
     *
     * @return array<string, mixed>
     */
    public function filterOptions(): array
    {
        return [
            'programs' => Program::query()->select(['id', 'name'])->orderBy('name')->get(),
            'users' => User::query()->select(['id', 'name'])->orderBy('name')->get(),
        ];
    }

    /**
     * A lead with everything the detail page shows.
     */
    public function detail(Lead $lead): Lead
    {
        return $lead->load([
            'program:id,name,country_id',
            'program.country:id,flag',
            'caseFile:id,lead_id,case_code',
            'assignee:id,name',
            'notes.user:id,name',
        ]);
    }

    /**
     * Move a lead through the pipeline / reassign it.
     */
    public function update(UpdateLeadRequest $request, Lead $lead): Lead
    {
        $lead->update($request->validated());

        $this->activity->log('lead.updated', $lead, [
            'status' => $lead->status->value,
            'assigned_to' => $lead->assigned_to,
        ]);

        return $lead;
    }

    /**
     * Append an activity note to a lead.
     */
    public function addNote(StoreLeadNoteRequest $request, Lead $lead): LeadNote
    {
        return $lead->notes()->create([
            'user_id' => $request->user()->id,
            'note' => $request->validated('note'),
            'follow_up_at' => $request->validated('follow_up_at'),
        ]);
    }
}
