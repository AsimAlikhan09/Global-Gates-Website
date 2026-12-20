<?php

namespace Tests\Feature;

use App\Models\CaseFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CaseTrackerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_tracker_index_renders(): void
    {
        $this->get('/case-tracker')->assertOk();
    }

    public function test_a_valid_otp_opens_the_case_timeline(): void
    {
        $caseFile = CaseFile::query()->firstOrFail();

        $caseFile->otps()->create([
            'code' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->post('/case-tracker/verify', [
            'case_code' => $caseFile->case_code,
            'code' => '123456',
        ])->assertRedirect(route('tracker.show'));

        $this->get('/case-tracker/case')
            ->assertOk()
            ->assertSee($caseFile->case_code);
    }

    public function test_an_invalid_otp_does_not_open_the_case(): void
    {
        $caseFile = CaseFile::query()->firstOrFail();

        $this->post('/case-tracker/verify', [
            'case_code' => $caseFile->case_code,
            'code' => '000000',
        ])->assertSessionHasErrors('code');
    }
}
