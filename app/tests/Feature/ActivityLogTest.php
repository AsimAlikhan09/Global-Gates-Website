<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_updating_a_lead_status_writes_an_activity_log_entry(): void
    {
        $owner = User::query()->where('email', 'admin@globalgates.test')->firstOrFail();
        $lead = Lead::query()->where('status', LeadStatus::New)->firstOrFail();

        $this->actingAs($owner)
            ->patch('/admin/leads/'.$lead->id, ['status' => LeadStatus::Contacted->value])
            ->assertRedirect();

        $this->assertSame(LeadStatus::Contacted, $lead->fresh()->status);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $owner->id,
            'subject_type' => $lead->getMorphClass(),
            'subject_id' => $lead->id,
            'action' => 'lead.updated',
        ]);
    }

    public function test_the_activity_log_datatable_returns_data(): void
    {
        $owner = User::query()->where('email', 'admin@globalgates.test')->firstOrFail();

        $response = $this->actingAs($owner)->getJson('/admin/activity-logs/datatable');

        $response->assertOk();
        $response->assertJsonStructure(['data', 'recordsTotal', 'draw']);
    }
}
