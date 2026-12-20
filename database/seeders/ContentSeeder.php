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

        foreach (Setting::DEFAULTS as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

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
        $posts = [
            [
                'title' => 'How to prepare documents for a work visa',
                'slug' => 'prepare-documents-work-visa',
                'excerpt' => 'A practical checklist of the documents most work visa files require.',
                'body' => '<p>Gather your passport, qualifications, and employment evidence before you apply. A complete file greatly reduces delays.</p><p>Start with identity documents, then qualifications, then employment proof.</p>',
                'author' => 'Ayesha Khan',
            ],
            [
                'title' => 'Study visa timeline: what to expect',
                'slug' => 'study-visa-timeline',
                'excerpt' => 'From offer letter to visa grant, here is the typical study visa journey.',
                'body' => '<p>Most study visa applications are decided within four to eight weeks of a complete submission.</p><p>Plan for the intake deadline, not just the visa deadline.</p>',
                'author' => 'Bilal Ahmed',
            ],
            [
                'title' => 'IELTS vs PTE: which English test should you take?',
                'slug' => 'ielts-vs-pte',
                'excerpt' => 'Both are accepted, but they suit different candidates. Here is how to choose.',
                'body' => '<p>IELTS remains the most widely accepted test, while PTE is computer-marked and often returns results faster.</p><p>Check the specific requirement for your visa and occupation before you book.</p>',
                'author' => 'Ayesha Khan',
            ],
            [
                'title' => 'Understanding the points-based skilled migration system',
                'slug' => 'points-based-migration',
                'excerpt' => 'Age, experience, English and qualifications all earn points. Here is how they add up.',
                'body' => '<p>Points-based systems reward younger, more qualified applicants with strong English.</p><p>We model your score before you lodge an Expression of Interest.</p>',
                'author' => 'Ayesha Khan',
            ],
            [
                'title' => 'Police clearance certificates explained',
                'slug' => 'police-clearance-explained',
                'excerpt' => 'What a police clearance is, how long it takes and how to avoid common mistakes.',
                'body' => '<p>A police clearance proves you have no relevant criminal history in the countries you have lived in.</p><p>Apply early: processing can take several weeks.</p>',
                'author' => 'Sara Malik',
            ],
            [
                'title' => 'Five mistakes that delay visa applications',
                'slug' => 'five-visa-mistakes',
                'excerpt' => 'Small inconsistencies cause most delays. Here are the five we see most often.',
                'body' => '<p>Inconsistent dates, missing translations, unsigned forms, unexplained funds and outdated documents cause the majority of delays.</p>',
                'author' => 'Sara Malik',
            ],
            [
                'title' => 'Bringing your family: dependent visas explained',
                'slug' => 'dependent-visas',
                'excerpt' => 'How partners and children can be included in your application.',
                'body' => '<p>Most work and residence visas allow you to include a partner and dependent children.</p><p>Evidence of the relationship is essential.</p>',
                'author' => 'Bilal Ahmed',
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->create([
                'title' => $post['title'],
                'slug' => $post['slug'],
                'excerpt' => $post['excerpt'],
                'body' => $post['body'],
                'published_at' => now(),
                'meta' => ['author' => $post['author']],
            ]);
        }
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
