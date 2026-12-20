<?php

namespace App\Services;

use App\Http\Requests\Admin\TeamMemberRequest;
use App\Models\TeamMember;

class TeamMemberService
{
    public function __construct(private ImageService $images) {}

    public function create(TeamMemberRequest $request): TeamMember
    {
        return $this->save($request, new TeamMember);
    }

    public function update(TeamMemberRequest $request, TeamMember $member): TeamMember
    {
        return $this->save($request, $member);
    }

    public function delete(TeamMember $member): void
    {
        $member->delete();
        $this->images->delete($member->photo);
    }

    private function save(TeamMemberRequest $request, TeamMember $member): TeamMember
    {
        $old = $member->photo;

        $member->fill($request->safe()->only(['name', 'role', 'bio']));
        $member->sort_order = $request->integer('sort_order');

        if ($request->hasFile('photo')) {
            $member->photo = $this->images->store($request->file('photo'), 'team', 800, 400);
        } elseif ($request->boolean('remove_photo')) {
            $member->photo = null;
        }

        $member->save();

        if ($old !== $member->photo) {
            $this->images->delete($old);
        }

        return $member;
    }
}
