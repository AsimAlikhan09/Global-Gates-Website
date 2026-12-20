<?php

namespace App\Services;

use App\Enums\LeadBand;
use App\Models\Country;
use App\Models\Lead;
use App\Models\Program;

class DashboardService
{
    /**
     * Aggregate KPI figures for the admin dashboard. All counts are resolved in SQL.
     *
     * @return array<string, mixed>
     */
    public function kpis(): array
    {
        $totals = Lead::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status <> 'new' THEN 1 ELSE 0 END) as converted")
            ->first();

        return [
            'leads_today' => Lead::query()->whereDate('leads.created_at', today())->count(),
            'leads_week' => Lead::query()->where('leads.created_at', '>=', now()->startOfWeek())->count(),
            'strong_leads' => Lead::query()->where('leads.band', LeadBand::Strong)->count(),
            'total_leads' => (int) $totals->total,
            'converted_leads' => (int) $totals->converted,
            'by_status' => Lead::query()
                ->selectRaw('leads.status, COUNT(*) as total')
                ->groupBy('leads.status')
                ->orderByDesc('total')
                ->get(),
            'top_programs' => Program::query()
                ->leftJoin('leads', 'leads.program_id', '=', 'programs.id')
                ->selectRaw('programs.name, COUNT(leads.id) as total')
                ->groupBy('programs.id', 'programs.name')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
            'top_countries' => Country::query()
                ->leftJoin('programs', 'programs.country_id', '=', 'countries.id')
                ->leftJoin('leads', 'leads.program_id', '=', 'programs.id')
                ->selectRaw('countries.name, COUNT(leads.id) as total')
                ->groupBy('countries.id', 'countries.name')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
        ];
    }
}
