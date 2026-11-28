<?php

namespace App\DataTables;

use App\Models\Consultation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ConsultationDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'consultations.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Lead', 'name' => 'leads.name', 'value' => 'lead_name', 'type' => 'text'],
            ['title' => 'Slot', 'name' => 'consultations.slot_at', 'value' => 'slot_at', 'type' => 'date'],
            ['title' => 'Mode', 'name' => 'consultations.mode', 'value' => 'mode', 'type' => 'map',
                'map' => ['online' => 'Online', 'office' => 'Office'],
                'class' => ['online' => 'bg-sky-100 text-sky-700', 'office' => 'bg-indigo-100 text-indigo-700'],
            ],
            ['title' => 'Status', 'name' => 'consultations.status', 'value' => 'status', 'type' => 'map',
                'map' => ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
                'class' => ['pending' => 'bg-amber-100 text-amber-700', 'confirmed' => 'bg-sky-100 text-sky-700', 'completed' => 'bg-emerald-100 text-emerald-700', 'cancelled' => 'bg-slate-200 text-slate-600'],
            ],
            ['title' => 'Phone', 'name' => 'leads.phone', 'value' => 'phone', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'consultations.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => '', 'name' => 'consultations.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.consultations.edit', ':id'), 'label' => 'Manage',
            ],
        ];
    }

    public function query(Request $request): Builder
    {
        return Consultation::query()
            ->leftJoin('leads', 'leads.id', '=', 'consultations.lead_id')
            ->select([
                'consultations.id',
                'consultations.slot_at',
                'consultations.mode',
                'consultations.status',
                'consultations.created_at',
                'leads.id as lead_id',
                'leads.name as lead_name',
                'leads.phone',
            ])
            ->when($request->status, function ($q, $status) {
                $q->where('consultations.status', $status);
            })
            ->when($request->mode, function ($q, $mode) {
                $q->where('consultations.mode', $mode);
            })
            ->when($request->from, function ($q, $from) {
                $q->whereDate('consultations.slot_at', '>=', $from);
            })
            ->when($request->to, function ($q, $to) {
                $q->whereDate('consultations.slot_at', '<=', $to);
            });
    }
}
