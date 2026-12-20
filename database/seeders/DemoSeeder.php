<?php

namespace Database\Seeders;

use App\Enums\CaseStatus;
use App\Enums\ConsultationMode;
use App\Enums\ConsultationStatus;
use App\Enums\LeadBand;
use App\Enums\LeadStatus;
use App\Models\ActivityLog;
use App\Models\CaseFile;
use App\Models\CaseStage;
use App\Models\Consultation;
use App\Models\Lead;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Demo operational data so the admin panel, lead pipeline and case tracker
 * all look complete. Every record here is clearly demo/placeholder content.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::query()->where('email', 'admin@globalgates.test')->first();

        $this->caseStages();
        $this->leads($owner?->id);
        $this->consultations();
        $this->cases($owner?->id);
    }

    /**
     * A shared set of case stages plus a few program-specific ones.
     */
    private function caseStages(): void
    {
        $aewv = Program::query()->where('slug', 'aewv')->value('id');
        $csep = Program::query()->where('slug', 'csep')->value('id');

        CaseStage::query()->insert([
            ['program_id' => null, 'name' => 'Documents received', 'client_message' => 'We have received your documents and started the review.', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['program_id' => null, 'name' => 'File under assessment', 'client_message' => 'Your file is being assessed for completeness.', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['program_id' => null, 'name' => 'Application lodged', 'client_message' => 'Your application has been lodged with the authority.', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['program_id' => null, 'name' => 'Decision received', 'client_message' => 'A decision has been received on your application.', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['program_id' => $aewv, 'name' => 'Job check verified', 'client_message' => 'The employer job check has been verified.', 'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['program_id' => $csep, 'name' => 'Permit issued', 'client_message' => 'Your employment permit has been issued.', 'sort_order' => 6, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * A spread of leads across every pipeline status and eligibility band.
     */
    private function leads(?int $ownerId): void
    {
        $aewv = Program::query()->where('slug', 'aewv')->value('id');
        $csep = Program::query()->where('slug', 'csep')->value('id');
        $usa = Program::query()->where('slug', 'eb2-niw')->value('id');

        $this->lead($ownerId, 'Ali Raza', '+92 300 1111111', 'ali.raza@example.com', $aewv, 90, LeadBand::Strong, LeadStatus::New, 'eligibility', 0);
        $this->lead($ownerId, 'Maria Sheikh', '+92 300 2222222', 'maria.sheikh@example.com', $csep, 70, LeadBand::Strong, LeadStatus::Contacted, 'eligibility', 1);
        $this->lead($ownerId, 'Imran Iqbal', '+92 300 3333333', 'imran.iqbal@example.com', $aewv, 50, LeadBand::Possible, LeadStatus::Consultation, 'booking', 3);
        $this->lead($ownerId, 'Nadia Aslam', '+92 300 4444444', 'nadia.aslam@example.com', $usa, 50, LeadBand::Possible, LeadStatus::Documents, 'contact', 6);
        $this->lead($ownerId, 'Kamran Yousaf', '+92 300 5555555', 'kamran.yousaf@example.com', $csep, 30, LeadBand::NotYet, LeadStatus::New, 'eligibility', 1);
        $this->lead($ownerId, 'Sana Tariq', '+92 300 6666666', 'sana.tariq@example.com', $aewv, 80, LeadBand::Strong, LeadStatus::Submitted, 'eligibility', 9);
        $this->lead($ownerId, 'Bilal Nawaz', '+92 300 7777777', 'bilal.nawaz@example.com', $usa, 60, LeadBand::Possible, LeadStatus::Decision, 'contact', 12);
        $this->lead($ownerId, 'Hina Riaz', '+92 300 8888888', 'hina.riaz@example.com', null, 20, LeadBand::NotYet, LeadStatus::Closed, 'eligibility', 12);
    }

    private function lead(?int $ownerId, string $name, string $phone, string $email, ?int $programId, int $score, LeadBand $band, LeadStatus $status, string $source, int $daysAgo): void
    {
        $lead = Lead::query()->create([
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'program_id' => $programId,
            'form_version' => 1,
            'score' => $score,
            'band' => $band,
            'status' => $status,
            'source' => $source,
            'assigned_to' => $ownerId,
            'answers' => ['demo' => true, 'note' => 'Seeded demo lead'],
            'utm_source' => 'demo',
        ]);

        $lead->forceFill(['created_at' => now()->subDays($daysAgo)])->save();

        $lead->notes()->create([
            'user_id' => $ownerId,
            'note' => 'Demo note: initial contact attempted, awaiting client reply.',
            'follow_up_at' => now()->addDays(2),
        ]);
    }

    private function consultations(): void
    {
        $leads = Lead::query()->orderBy('id')->limit(3)->get(['id']);

        $this->consultation($leads[0]->id ?? null, now()->addDay()->setTime(10, 0), ConsultationMode::Online, ConsultationStatus::Pending);
        $this->consultation($leads[1]->id ?? null, now()->addDay()->setTime(14, 0), ConsultationMode::Office, ConsultationStatus::Confirmed);
        $this->consultation($leads[2]->id ?? null, now()->addDays(2)->setTime(11, 0), ConsultationMode::Online, ConsultationStatus::Completed);
    }

    private function consultation(?int $leadId, Carbon $slot, ConsultationMode $mode, ConsultationStatus $status): void
    {
        if ($leadId !== null) {
            Consultation::query()->create([
                'lead_id' => $leadId,
                'slot_at' => $slot,
                'mode' => $mode,
                'status' => $status,
                'notes' => 'Demo consultation record.',
            ]);
        }
    }

    private function cases(?int $ownerId): void
    {
        $this->caseFile($ownerId, 'GG-DEMO-0001', LeadStatus::Documents, CaseStatus::InProgress, 1);
        $this->caseFile($ownerId, 'GG-DEMO-0002', LeadStatus::Submitted, CaseStatus::Open, 2);
        $this->caseFile($ownerId, 'GG-DEMO-0003', LeadStatus::Decision, CaseStatus::Decided, 3);
    }

    private function caseFile(?int $ownerId, string $code, LeadStatus $leadStatus, CaseStatus $status, int $stagesDone): void
    {
        $lead = Lead::query()->where('status', $leadStatus)->first();

        if ($lead === null) {
            return;
        }

        $stages = CaseStage::query()->whereNull('program_id')->ordered();

        $caseFile = CaseFile::query()->create([
            'lead_id' => $lead->id,
            'program_id' => $lead->program_id ?? Program::query()->where('slug', 'aewv')->value('id'),
            'case_code' => $code,
            'stage_id' => $stages->clone()->skip($stagesDone)->value('id'),
            'status' => $status,
        ]);

        $caseFile->updates()->create([
            'stage_id' => $stages->clone()->value('id'),
            'message' => 'Your case has been opened and your documents are being reviewed.',
        ]);
        $caseFile->updates()->create([
            'stage_id' => $caseFile->stage_id,
            'message' => 'Demo update: your file has moved to the current stage.',
        ]);

        ActivityLog::query()->create([
            'user_id' => $ownerId,
            'subject_type' => $caseFile->getMorphClass(),
            'subject_id' => $caseFile->getKey(),
            'action' => 'case.opened',
            'changes' => ['case_code' => $caseFile->case_code],
        ]);
    }
}
