<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ActivityLogDataTable;
use App\Http\Controllers\Controller;
use App\Services\ActivityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function __construct(private ActivityService $activity) {}

    public function index(ActivityLogDataTable $table): View
    {
        return view('admin.activity-logs.index', [
            'headers' => $table->headers(),
        ] + $this->activity->filterOptions());
    }

    public function datatable(Request $request, ActivityLogDataTable $table): JsonResponse
    {
        return $table->json($request);
    }
}
