<?php

namespace App\Services;

use App\Enums\CaseStatus;
use App\Enums\ConsultationStatus;
use App\Enums\LeadBand;
use App\Enums\LeadStatus;
use App\Models\ActivityLog;
use App\Models\CaseFile;
use App\Models\CaseStage;
use App\Models\ChatConversation;
use App\Models\Consultation;
use App\Models\Country;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\Program;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;

class DashboardService
{
    public const TREND_DAYS = 14;

    /**
     * Everything the admin dashboard shows. All counts are resolved in SQL.
     *
     * @return array<string, mixed>
     */
    public function kpis(): array
    {
        return [
            'statuses' => LeadStatus::cases(),
            'totals' => Lead::query()
                ->selectRaw(
                    'COUNT(*) as total,
                    SUM(CASE WHEN leads.status <> ? THEN 1 ELSE 0 END) as contacted,
                    SUM(CASE WHEN leads.band = ? THEN 1 ELSE 0 END) as strong,
                    SUM(CASE WHEN leads.created_at >= ? THEN 1 ELSE 0 END) as week',
                    [LeadStatus::New->value, LeadBand::Strong->value, now()->subDays(7)],
                )
                ->first(),
            'followups_due' => $this->followUps()->where('lead_notes.follow_up_at', '<=', now()->endOfDay())->count(),
            'consultations_today' => $this->upcoming()->whereDate('consultations.slot_at', today())->count(),
            'chats_waiting' => ChatConversation::query()->open()->unread()->count(),
            'by_status' => Lead::query()
                ->selectRaw('leads.status, COUNT(*) as total')
                ->groupBy('leads.status')
                ->toBase()
                ->pluck('total', 'status'),
            'trend' => Lead::query()
                ->selectRaw(
                    'DATE(leads.created_at) as day, COUNT(*) as total,
                    SUM(CASE WHEN leads.band = ? THEN 1 ELSE 0 END) as strong,
                    SUM(CASE WHEN leads.band = ? THEN 1 ELSE 0 END) as possible,
                    SUM(CASE WHEN leads.band = ? AND leads.form_version IS NOT NULL THEN 1 ELSE 0 END) as not_yet,
                    SUM(CASE WHEN leads.form_version IS NULL THEN 1 ELSE 0 END) as unchecked',
                    [LeadBand::Strong->value, LeadBand::Possible->value, LeadBand::NotYet->value],
                )
                ->whereDate('leads.created_at', '>', today()->subDays(self::TREND_DAYS))
                ->groupByRaw('DATE(leads.created_at)')
                ->orderBy('day')
                ->toBase()
                ->get()
                ->keyBy('day'),
            'trend_days' => self::TREND_DAYS,
            'top_services' => Service::query()
                ->leftJoin('leads', function ($join) {
                    $join->on('leads.service_id', '=', 'services.id')->whereNull('leads.deleted_at');
                })
                ->selectRaw('services.id, services.name, services.icon, COUNT(leads.id) as total, COUNT(leads.package_id) as packaged')
                ->groupBy('services.id', 'services.name', 'services.icon')
                ->orderByDesc('total')
                ->orderBy('services.name')
                ->limit(5)
                ->get(),
            'top_programs' => Program::query()
                ->leftJoin('leads', function ($join) {
                    $join->on('leads.program_id', '=', 'programs.id')->whereNull('leads.deleted_at');
                })
                ->selectRaw('programs.id, programs.name, COUNT(leads.id) as total')
                ->groupBy('programs.id', 'programs.name')
                ->orderByDesc('total')
                ->orderBy('programs.name')
                ->limit(5)
                ->get(),
            'destinations' => Country::query()
                ->leftJoin('programs', 'programs.country_id', '=', 'countries.id')
                ->leftJoin('leads', function ($join) {
                    $join->on('leads.program_id', '=', 'programs.id')->whereNull('leads.deleted_at');
                })
                ->selectRaw('countries.id, countries.name, countries.flag, COUNT(leads.id) as total')
                ->groupBy('countries.id', 'countries.name', 'countries.flag')
                ->orderByDesc('total')
                ->get(),
            'consultations' => $this->upcoming()
                ->with('lead:id,name,phone')
                ->orderBy('consultations.slot_at')
                ->limit(5)
                ->get(),
            'followups' => $this->followUps()
                ->with('lead:id,name,phone')
                ->orderBy('lead_notes.follow_up_at')
                ->limit(4)
                ->get(),
            'cases' => CaseFile::query()
                ->with(['lead:id,name', 'program:id,name', 'stage:id,name'])
                ->select(['cases.id', 'cases.case_code', 'cases.lead_id', 'cases.program_id', 'cases.stage_id', 'cases.status', 'cases.updated_at'])
                ->selectSub($this->caseStages(), 'stages_total')
                ->selectSub(
                    $this->caseStages()->whereRaw('case_stages.sort_order <= (SELECT s.sort_order FROM case_stages s WHERE s.id = cases.stage_id)'),
                    'stages_done',
                )
                ->whereIn('cases.status', [CaseStatus::Open, CaseStatus::InProgress])
                ->orderByDesc('cases.updated_at')
                ->limit(5)
                ->get(),
            'activity' => ActivityLog::query()
                ->with('user:id,name')
                ->latest('activity_logs.id')
                ->limit(6)
                ->get(),
        ];
    }

    private function upcoming(): Builder
    {
        return Consultation::query()
            ->whereHas('lead')
            ->where('consultations.slot_at', '>=', today())
            ->whereIn('consultations.status', [ConsultationStatus::Pending, ConsultationStatus::Confirmed]);
    }

    /**
     * Follow-ups promised on leads that are still open, overdue ones included.
     */
    private function followUps(): Builder
    {
        return LeadNote::query()
            ->whereNull('lead_notes.completed_at')
            ->where('lead_notes.follow_up_at', '<=', now()->addDays(7)->endOfDay())
            ->whereHas('lead', function ($q) {
                $q->where('leads.status', '<>', LeadStatus::Closed);
            });
    }

    /**
     * Count of the stages that apply to the outer case: shared ones plus its program's own.
     */
    private function caseStages(): Builder
    {
        return CaseStage::query()
            ->selectRaw('COUNT(*)')
            ->where(function ($q) {
                $q->whereNull('case_stages.program_id')
                    ->orWhereColumn('case_stages.program_id', 'cases.program_id');
            });
    }
}
