<?php

namespace App\DataTables;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ActivityLogDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'activity_logs.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'User', 'name' => 'users.name', 'value' => 'user_name', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'activity_logs.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Action', 'name' => 'activity_logs.action', 'value' => 'action', 'type' => 'text'],
            ['title' => 'Subject', 'name' => 'activity_logs.subject_type', 'value' => 'subject_type', 'type' => 'text'],
            ['title' => 'Subject ID', 'name' => 'activity_logs.subject_id', 'value' => 'subject_id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Changes', 'name' => 'activity_logs.changes', 'value' => 'changes_summary', 'type' => 'text', 'searchable' => false],
        ];
    }

    public function query(Request $request): Builder
    {
        return ActivityLog::query()
            ->leftJoin('users', 'users.id', '=', 'activity_logs.user_id')
            ->select([
                'activity_logs.id',
                'activity_logs.created_at',
                'activity_logs.action',
                'activity_logs.subject_type',
                'activity_logs.subject_id',
                'users.name as user_name',
            ])
            ->selectRaw('COALESCE(activity_logs.changes, \'\') as changes_summary')
            ->when($request->action, function ($q, $action) {
                $q->where('activity_logs.action', $action);
            })
            ->when($request->user_id, function ($q, $userId) {
                $q->where('activity_logs.user_id', $userId);
            })
            ->when($request->from, function ($q, $from) {
                $q->whereDate('activity_logs.created_at', '>=', $from);
            })
            ->when($request->to, function ($q, $to) {
                $q->whereDate('activity_logs.created_at', '<=', $to);
            });
    }
}
