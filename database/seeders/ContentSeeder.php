<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Program;
use App\Models\Setting;
use App\Models\Story;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $aewv = Program::query()->where('slug', 'aewv')->value('id');
        $csep = Program::query()->where('slug', 'csep')->value('id');
        $newZealand = Country::query()->where('slug', 'new-zealand')->value('id');
        $ireland = Country::query()->where('slug', 'ireland')->value('id');
        $australia = Country::query()->where('slug', 'australia')->value('id');
        $usa = Country::query()->where('slug', 'united-states')->value('id');

        Setting::query()->upsert([
            ['key' => 'company_name', 'value' => Setting::DEFAULTS['company_name']],
            ['key' => 'phone', 'value' => Setting::DEFAULTS['phone']],
            ['key' => 'whatsapp', 'value' => Setting::DEFAULTS['whatsapp']],
            ['key' => 'email', 'value' => Setting::DEFAULTS['email']],
            ['key' => 'address', 'value' => Setting::DEFAULTS['address']],
            ['key' => 'license_number', 'value' => Setting::DEFAULTS['license_number']],
        ], ['key'], ['value']);

        $this->team();
        $this->stories($aewv, $csep, $newZealand, $ireland, $australia, $usa);
        $this->posts();
        $this->faqs($aewv, $csep);
    }

    private function team(): void
    {
        // Sample people with drawn portraits. Replace them with the real team before launch.
        TeamMember::query()->insert([
            [
                'name' => 'Ayesha Khan', 'role' => 'Founder and Lead Consultant',
                'bio' => 'Takes the first call on work and residence cases, and tells you plainly if it is too early to apply.',
                'photo' => 'images/team/ayesha.svg',
                'sort_order' => 1, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Bilal Ahmed', 'role' => 'Study Visa Specialist',
                'bio' => 'Helps students match courses, intakes and funds before the visa file is opened.',
                'photo' => 'images/team/bilal.svg',
                'sort_order' => 2, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Sara Malik', 'role' => 'Documentation Manager',
                'bio' => 'Reads every page of your file for gaps, dates and translations before it is lodged.',
                'photo' => 'images/team/sara.svg',
                'sort_order' => 3, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Hamza Tariq', 'role' => 'Case Coordinator',
                'bio' => 'Keeps your case tracker up to date and chases the papers that are still missing.',
                'photo' => 'images/team/hamza.svg',
                'sort_order' => 4, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Fatima Noor', 'role' => 'Client Relations',
                'bio' => 'Answers your messages and books your calls, in Urdu, Punjabi or English.',
                'photo' => 'images/team/fatima.svg',
                'sort_order' => 5, 'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }

    private function stories(?int $aewv, ?int $csep, ?int $newZealand, ?int $ireland, ?int $australia, ?int $usa): void
    {
        Story::query()->insert([
            [
                'name' => 'Hassan R.', 'program_id' => $aewv, 'country_id' => $newZealand,
                'summary' => 'Approved for an Accredited Employer Work Visa within 8 weeks.',
                'consent_at' => now(), 'is_published' => true, 'sort_order' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Fatima S.', 'program_id' => $aewv, 'country_id' => $newZealand,
                'summary' => 'Moved to New Zealand with a skilled role and family sponsorship.',
                'consent_at' => now(), 'is_published' => true, 'sort_order' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Usman T.', 'program_id' => null, 'country_id' => $newZealand,
                'summary' => 'Received a study visa offer and started a master’s programme.',
                'consent_at' => now(), 'is_published' => true, 'sort_order' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Demo — Client Story', 'program_id' => $csep, 'country_id' => $ireland,
                'summary' => 'Demo story placeholder. Shows how a case outcome is presented. Replace with a real, consented story.',
                'consent_at' => now(), 'is_published' => true, 'sort_order' => 4,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Demo — Client Story', 'program_id' => null, 'country_id' => $australia,
                'summary' => 'Demo story placeholder illustrating a skilled migration outcome. Replace before launch.',
                'consent_at' => now(), 'is_published' => true, 'sort_order' => 5,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Demo — Client Story', 'program_id' => null, 'country_id' => $usa,
                'summary' => 'Demo story placeholder illustrating a national interest outcome. Replace before launch.',
                'consent_at' => now(), 'is_published' => true, 'sort_order' => 6,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }

    private function posts(): void
    {
        $this->post(
            'How to prepare documents for a work visa',
            'prepare-documents-work-visa',
            'Ayesha Khan',
            'A practical checklist of the documents most work visa files require.',
            '<p>Gather your passport, qualifications, and employment evidence before you apply. A complete file greatly reduces delays.</p><p>Start with identity documents, then qualifications, then employment proof.</p>',
        );
        $this->post(
            'Study visa timeline: what to expect',
            'study-visa-timeline',
            'Bilal Ahmed',
            'From offer letter to visa grant, here is the typical study visa journey.',
            '<p>Most study visa applications are decided within four to eight weeks of a complete submission.</p><p>Plan for the intake deadline, not just the visa deadline.</p>',
        );
        $this->post(
            'IELTS vs PTE: which English test should you take?',
            'ielts-vs-pte',
            'Ayesha Khan',
            'Both are accepted, but they suit different candidates. Here is how to choose.',
            '<p>IELTS remains the most widely accepted test, while PTE is computer-marked and often returns results faster.</p><p>Check the specific requirement for your visa and occupation before you book.</p>',
        );
        $this->post(
            'Understanding the points-based skilled migration system',
            'points-based-migration',
            'Ayesha Khan',
            'Age, experience, English and qualifications all earn points. Here is how they add up.',
            '<p>Points-based systems reward younger, more qualified applicants with strong English.</p><p>We model your score before you lodge an Expression of Interest.</p>',
        );
        $this->post(
            'Police clearance certificates explained',
            'police-clearance-explained',
            'Sara Malik',
            'What a police clearance is, how long it takes and how to avoid common mistakes.',
            '<p>A police clearance proves you have no relevant criminal history in the countries you have lived in.</p><p>Apply early: processing can take several weeks.</p>',
        );
        $this->post(
            'Five mistakes that delay visa applications',
            'five-visa-mistakes',
            'Sara Malik',
            'Small inconsistencies cause most delays. Here are the five we see most often.',
            '<p>Inconsistent dates, missing translations, unsigned forms, unexplained funds and outdated documents cause the majority of delays.</p>',
        );
        $this->post(
            'Bringing your family: dependent visas explained',
            'dependent-visas',
            'Bilal Ahmed',
            'How partners and children can be included in your application.',
            '<p>Most work and residence visas allow you to include a partner and dependent children.</p><p>Evidence of the relationship is essential.</p>',
        );
    }

    private function post(string $title, string $slug, string $author, string $excerpt, string $body): void
    {
        Post::query()->create([
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $excerpt,
            'body' => $body,
            'published_at' => now(),
            'meta' => ['author' => $author],
        ]);
    }

    private function faqs(?int $aewv, ?int $csep): void
    {
        Faq::query()->insert([
            [
                'program_id' => null,
                'question' => 'Do you guarantee a visa?',
                'answer' => 'No. Visa decisions are made solely by the immigration authorities. We prepare the strongest possible case.',
                'sort_order' => 1, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'program_id' => null,
                'question' => 'How long does the eligibility check take?',
                'answer' => 'About three minutes. You answer six short questions and get an instant honest result.',
                'sort_order' => 2, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'program_id' => null,
                'question' => 'What does a consultation cost?',
                'answer' => 'The first eligibility check is free. Paid consultations are quoted after we understand your case.',
                'sort_order' => 3, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'program_id' => $aewv,
                'question' => 'What is the Accredited Employer Work Visa?',
                'answer' => 'It lets you work in New Zealand for an employer accredited by Immigration New Zealand.',
                'sort_order' => 4, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'program_id' => $csep,
                'question' => 'Who qualifies for a Critical Skills Employment Permit?',
                'answer' => 'Professionals with a job offer in an eligible in-demand occupation, usually with a relevant degree and two years of experience.',
                'sort_order' => 5, 'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
