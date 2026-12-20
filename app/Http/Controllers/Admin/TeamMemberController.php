<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\TeamMemberDataTable;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeamMemberRequest;
use App\Models\TeamMember;
use App\Services\TeamMemberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function __construct(private TeamMemberService $team) {}

    public function index(TeamMemberDataTable $table): View
    {
        return view('admin.team.index', ['headers' => $table->headers()]);
    }

    public function datatable(Request $request, TeamMemberDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.team.create');
    }

    public function store(TeamMemberRequest $request): RedirectResponse
    {
        $this->team->create($request);

        return ResponseHelper::redirect('admin.team.index', 'Team member added.');
    }

    public function edit(TeamMember $member): View
    {
        return view('admin.team.edit', ['member' => $member]);
    }

    public function update(TeamMemberRequest $request, TeamMember $member): RedirectResponse
    {
        $this->team->update($request, $member);

        return ResponseHelper::redirect('admin.team.index', 'Team member saved.');
    }

    public function destroy(TeamMember $member): RedirectResponse
    {
        $this->team->delete($member);

        return ResponseHelper::redirect('admin.team.index', 'Team member deleted.');
    }
}
