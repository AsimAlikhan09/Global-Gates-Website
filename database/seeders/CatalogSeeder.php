<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Program;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $newZealand = Country::create([
            'name' => 'New Zealand', 'slug' => 'new-zealand', 'flag' => 'nz',
            'summary' => 'Accredited employer work visas and skilled residence pathways.',
            'is_active' => true, 'sort_order' => 1,
        ]);
        $ireland = Country::create([
            'name' => 'Ireland', 'slug' => 'ireland', 'flag' => 'ie',
            'summary' => 'Critical skills employment and long-term residency.',
            'is_active' => true, 'sort_order' => 2,
        ]);
        $australia = Country::create([
            'name' => 'Australia', 'slug' => 'australia', 'flag' => 'au',
            'summary' => 'Skilled migration, nominated and regional visas.',
            'is_active' => true, 'sort_order' => 3,
        ]);
        $usa = Country::create([
            'name' => 'United States', 'slug' => 'united-states', 'flag' => 'us',
            'summary' => 'National interest waivers for advanced professionals.',
            'is_active' => true, 'sort_order' => 4,
        ]);

        $this->withForm($newZealand->programs()->create([
            'name' => 'Accredited Employer Work Visa', 'slug' => 'aewv', 'code' => 'AEWV',
            'summary' => 'Work in New Zealand with an accredited employer.', 'sort_order' => 1,
            'checklist' => [
                'Passport valid for at least 6 months',
                'Signed employment agreement from an accredited employer',
                'Job check or accredited employer confirmation',
                'Relevant qualifications and transcripts',
                'Skills and work experience evidence',
                'Police clearance certificate',
                'Medical certificate from an approved panel physician',
                'English language test result (if required)',
            ],
        ]));

        $this->withForm($ireland->programs()->create([
            'name' => 'Critical Skills Employment Permit', 'slug' => 'csep', 'code' => 'CSEP',
            'summary' => 'Fast-track permit for in-demand occupations.', 'sort_order' => 1,
            'checklist' => [
                'Passport bio page and previous visas',
                'Signed job offer for an eligible occupation',
                'Employment contract (2 year minimum)',
                'Degree certificates or professional qualification',
                'Two years of relevant work experience',
                'Police clearance certificate',
                'Proof of address and passport photographs',
                'Private medical insurance evidence',
            ],
        ]));

        $this->withForm($australia->programs()->create([
            'name' => 'Global Talent Visa (858)', 'slug' => 'subclass-858', 'code' => '858',
            'summary' => 'For internationally recognised talent.', 'sort_order' => 1,
            'checklist' => [
                'Passport and identity documents',
                'Evidence of internationally recognised achievements',
                'Nominator endorsement from an eligible organisation',
                'Subject Matter Expert recommendation',
                'Curriculum vitae with publication or project list',
                'Health and character documents',
                'Salary evidence above the income threshold',
                'Certified translations of all non-English documents',
            ],
        ]));
        $this->withForm($australia->programs()->create([
            'name' => 'Skilled Independent Visa (189)', 'slug' => 'subclass-189', 'code' => '189',
            'summary' => 'Points-based permanent residence.', 'sort_order' => 2,
            'checklist' => [
                'Passport and birth certificate',
                'Skills assessment for your occupation',
                'English language test result (IELTS or PTE)',
                'Employment references and payslips',
                'Degree certificates and transcripts',
                'Expression of Interest in SkillSelect',
                'Health examinations and police checks',
                'Proof of Australian work experience (if any)',
            ],
        ]));
        $this->withForm($australia->programs()->create([
            'name' => 'Skilled Nominated Visa (190)', 'slug' => 'subclass-190', 'code' => '190',
            'summary' => 'State or territory nominated residence.', 'sort_order' => 3,
            'checklist' => [
                'Passport and identity documents',
                'Positive skills assessment',
                'State or territory nomination approval',
                'English language test result',
                'Points evidence (qualifications, experience, age)',
                'Health and character documents',
                'Commitment to living in the nominating state',
                'Certified copies of all supporting records',
            ],
        ]));
        $this->withForm($australia->programs()->create([
            'name' => 'Skilled Work Regional Visa (491)', 'slug' => 'subclass-491', 'code' => '491',
            'summary' => 'Regional work and residence pathway.', 'sort_order' => 4,
            'checklist' => [
                'Passport and birth certificate',
                'Skills assessment for a regional occupation',
                'State or family sponsorship in a designated area',
                'English language test result',
                'Points evidence for regional eligibility',
                'Health and character documents',
                'Family members included in the application',
                'Proof of genuine intention to live regionally',
            ],
        ]));

        $this->withForm($usa->programs()->create([
            'name' => 'EB-2 National Interest Waiver', 'slug' => 'eb2-niw', 'code' => 'EB2NIW',
            'summary' => 'Green card for professionals of national interest.', 'sort_order' => 1,
            'checklist' => [
                'Passport and identity documents',
                'Advanced degree or exceptional ability evidence',
                'Proof your work serves the US national interest',
                'Letters of recommendation from experts',
                'Publication and citation record',
                'Detailed résumé and project evidence',
                'Police clearance and medical examination',
                'I-140 petition supporting statement',
            ],
        ]));
    }

    /**
     * Attach the shared eligibility form and its fields to a program.
     */
    private function withForm(Program $program): void
    {
        $form = $program->eligibilityForms()->create(['version' => 1, 'is_active' => true]);

        $form->fields()->createMany([
            [
                'key' => 'age', 'label' => 'What is your age group?', 'type' => 'select', 'weight' => 20, 'sort_order' => 1,
                'options' => ['18-24', '25-34', '35-45', '46+'],
                'rules' => ['qualifying' => ['18-24', '25-34', '35-45']],
            ],
            [
                'key' => 'education', 'label' => 'What is your highest education?', 'type' => 'select', 'weight' => 20, 'sort_order' => 2,
                'options' => ['diploma', 'bachelor', 'master', 'other'],
                'rules' => ['qualifying' => ['diploma', 'bachelor', 'master']],
            ],
            [
                'key' => 'experience', 'label' => 'How much relevant work experience do you have?', 'type' => 'select', 'weight' => 20, 'sort_order' => 3,
                'options' => ['0-2', '3-5', '6+'],
                'rules' => ['qualifying' => ['3-5', '6+']],
            ],
            [
                'key' => 'english', 'label' => 'What is your English test result?', 'type' => 'select', 'weight' => 20, 'sort_order' => 4,
                'options' => ['none', 'ielts-6.0', 'ielts-6.5', 'ielts-7.0', 'pte-65'],
                'rules' => ['qualifying' => ['ielts-6.5', 'ielts-7.0', 'pte-65']],
            ],
            [
                'key' => 'funds', 'label' => 'Do you have settlement funds available?', 'type' => 'select', 'weight' => 10, 'sort_order' => 5,
                'options' => ['yes', 'no'],
                'rules' => ['qualifying' => ['yes']],
            ],
            [
                'key' => 'health', 'label' => 'Are your health and police records clear?', 'type' => 'select', 'weight' => 10, 'sort_order' => 6,
                'options' => ['clear', 'not-sure'],
                'rules' => ['qualifying' => ['clear']],
            ],
        ]);
    }
}
