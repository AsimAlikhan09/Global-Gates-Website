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

        $rows = [
            ['Ali Raza', '+92 300 1111111', 'ali.raza@example.com', $aewv, 90, LeadBand::Strong, LeadStatus::New, 'eligibility', 0],
            ['Maria Sheikh', '+92 300 2222222', 'maria.sheikh@example.com', $csep, 70, LeadBand::Strong, LeadStatus::Contacted, 'eligibility', 1],
            ['Imran Iqbal', '+92 300 3333333', 'imran.iqbal@example.com', $aewv, 50, LeadBand::Possible, LeadStatus::Consultation, 'booking', 3],
            ['Nadia Aslam', '+92 300 4444444', 'nadia.aslam@example.com', $usa, 50, LeadBand::Possible, LeadStatus::Documents, 'contact', 6],
            ['Kamran Yousaf', '+92 300 5555555', 'kamran.yousaf@example.com', $csep, 30, LeadBand::NotYet, LeadStatus::New, 'eligibility', 1],
            ['Sana Tariq', '+92 300 6666666', 'sana.tariq@example.com', $aewv, 80, LeadBand::Strong, LeadStatus::Submitted, 'eligibility', 9],
            ['Bilal Nawaz', '+92 300 7777777', 'bilal.nawaz@example.com', $usa, 60, LeadBand::Possible, LeadStatus::Decision, 'contact', 12],
            ['Hina Riaz', '+92 300 8888888', 'hina.riaz@example.com', null, 20, LeadBand::NotYet, LeadStatus::Closed, 'eligibility', 12],
        ];

        foreach ($rows as $row) {
            $lead = Lead::query()->create([
                'name' => $row[0],
                'phone' => $row[1],
                'email' => $row[2],
                'program_id' => $row[3],
                'form_version' => 1,
                'score' => $row[4],
                'band' => $row[5],
                'status' => $row[6],
                'source' => $row[7],
                'assigned_to' => $ownerId,
                'answers' => ['demo' => true, 'note' => 'Seeded demo lead'],
                'utm_source' => 'demo',
            ]);

            $lead->forceFill(['created_at' => now()->subDays($row[8])])->save();

            $lead->notes()->create([
                'user_id' => $ownerId,
                'note' => 'Demo note: initial contact attempted, awaiting client reply.',
                'follow_up_at' => now()->addDays(2),
            ]);
        }
    }

    private function consultations(): void
    {
        $leads = Lead::query()->orderBy('id')->limit(3)->get(['id']);

        $slots = [
            [$leads[0]->id ?? null, now()->addDay()->setTime(10, 0), ConsultationMode::Online, ConsultationStatus::Pending],
            [$leads[1]->id ?? null, now()->addDay()->setTime(14, 0), ConsultationMode::Office, ConsultationStatus::Confirmed],
            [$leads[2]->id ?? null, now()->addDays(2)->setTime(11, 0), ConsultationMode::Online, ConsultationStatus::Completed],
        ];

        foreach ($slots as $slot) {
            if ($slot[0] === null) {
                continue;
            }

            Consultation::query()->create([
                'lead_id' => $slot[0],
                'slot_at' => $slot[1],
                'mode' => $slot[2],
                'status' => $slot[3],
                'notes' => 'Demo consultation record.',
            ]);
        }
    }

    private function cases(?int $ownerId): void
    {
        $stageIds = CaseStage::query()->whereNull('program_id')->ordered()->pluck('id')->all();
        $aewv = Program::query()->where('slug', 'aewv')->value('id');

        $rows = [
            ['GG-DEMO-0001', LeadStatus::Documents, CaseStatus::InProgress, 1],
            ['GG-DEMO-0002', LeadStatus::Submitted, CaseStatus::Open, 2],
            ['GG-DEMO-0003', LeadStatus::Decision, CaseStatus::Decided, 3],
        ];

        foreach ($rows as $row) {
            $lead = Lead::query()->where('status', $row[1])->first();

            if ($lead === null) {
                continue;
            }

            $caseFile = CaseFile::query()->create([
                'lead_id' => $lead->id,
                'program_id' => $lead->program_id ?? $aewv,
                'case_code' => $row[0],
                'stage_id' => $stageIds[$row[3]] ?? null,
                'status' => $row[2],
            ]);

            $caseFile->updates()->create([
                'stage_id' => $stageIds[0] ?? null,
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
}
