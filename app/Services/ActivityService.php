<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityService
{
    /**
     * Filter options for the activity log datatable.
     *
     * @return array<string, mixed>
     */
    public function filterOptions(): array
    {
        return [
            'users' => User::query()->select(['id', 'name'])->orderBy('name')->get(),
            'actions' => ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action'),
        ];
    }

    /**
     * Record an admin action against a subject model.
     *
     * @param  array<string, mixed>  $changes
     */
    public function log(string $action, Model $subject, array $changes = []): ActivityLog
    {
        return ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'action' => $action,
            'changes' => $changes,
        ]);
    }
}
