<?php

namespace Tests\Feature;

use App\Enums\LeadBand;
use App\Models\Lead;
use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EligibilityFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function submit(array $answers): Lead
    {
        $program = Program::query()->where('slug', 'aewv')->firstOrFail();

        $this->post('/eligibility/'.$program->slug, [
            'name' => 'Test Applicant',
            'phone' => '+92 300 1234567',
            'email' => 'applicant@example.com',
            'answers' => $answers,
            'consent' => '1',
        ])->assertRedirect();

        return Lead::query()->latest('id')->firstOrFail();
    }

    public function test_all_qualifying_answers_produce_a_strong_band(): void
    {
        $lead = $this->submit([
            'age' => '25-34', 'education' => 'master', 'experience' => '6+',
            'english' => 'ielts-7.0', 'funds' => 'yes', 'health' => 'clear',
        ]);

        $this->assertSame(LeadBand::Strong, $lead->band);
        $this->assertSame(100, $lead->score);
    }

    public function test_mixed_answers_produce_a_possible_band(): void
    {
        $lead = $this->submit([
            'age' => '25-34', 'education' => 'bachelor', 'experience' => '0-2',
            'english' => 'none', 'funds' => 'no', 'health' => 'clear',
        ]);

        $this->assertSame(LeadBand::Possible, $lead->band);
        $this->assertSame(50, $lead->score);
    }

    public function test_no_qualifying_answers_produce_a_not_yet_band(): void
    {
        $lead = $this->submit([
            'age' => '46+', 'education' => 'other', 'experience' => '0-2',
            'english' => 'none', 'funds' => 'no', 'health' => 'not-sure',
        ]);

        $this->assertSame(LeadBand::NotYet, $lead->band);
        $this->assertSame(0, $lead->score);
    }

    public function test_the_signed_result_page_renders(): void
    {
        $lead = $this->submit([
            'age' => '25-34', 'education' => 'master', 'experience' => '6+',
            'english' => 'ielts-7.0', 'funds' => 'yes', 'health' => 'clear',
        ]);

        $program = Program::query()->where('slug', 'aewv')->firstOrFail();

        $this->get(URL::signedRoute('eligibility.result', [
            'program' => $program->slug,
            'lead' => $lead->id,
        ]))->assertOk();
    }
}
