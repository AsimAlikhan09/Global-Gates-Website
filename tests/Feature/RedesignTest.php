<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Jobs\SendCaseOtpJob;
use App\Models\CaseFile;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class RedesignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_an_unknown_address_shows_the_404_page_in_the_visitors_language(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee(__('site.lost_title', [], 'en'));

        $this->withSession(['locale' => 'ur'])->get('/no-such-page')
            ->assertNotFound()
            ->assertSee(__('site.lost_title', [], 'ur'));
    }

    public function test_a_tracker_code_is_sent_without_a_queue_worker(): void
    {
        Bus::fake();
        $caseFile = CaseFile::query()->with('lead')->firstOrFail();

        $this->post('/case-tracker/otp', [
            'case_code' => $caseFile->case_code,
            'phone' => $caseFile->lead->phone,
        ])->assertRedirect();

        Bus::assertDispatchedAfterResponse(SendCaseOtpJob::class);
    }

    public function test_a_pipeline_stop_moves_the_lead_and_keeps_its_assignee(): void
    {
        $owner = User::query()->where('role', 'owner')->firstOrFail();
        $lead = Lead::query()->where('status', LeadStatus::New)->firstOrFail();
        $lead->update(['assigned_to' => $owner->id]);

        $this->actingAs($owner)
            ->patch(route('admin.leads.update', $lead), ['status' => 'contacted'])
            ->assertRedirect();

        $this->assertSame(LeadStatus::Contacted, $lead->refresh()->status);
        $this->assertSame($owner->id, $lead->assigned_to);
        $this->get(route('admin.leads.show', $lead))->assertOk()->assertSee($lead->name);
    }

    public function test_an_article_suggests_other_articles(): void
    {
        $this->get('/blog/ielts-vs-pte')->assertOk()->assertSee(__('site.blog_more'));
    }
}
