<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\Post;
use App\Models\Program;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * The four services the website has always listed, now editable, each with starter packages.
 * Safe to run again: existing services are left as the office wrote them.
 *
 * Package prices are samples and only appear while SAMPLE_CONTENT is on; otherwise
 * packages start as "Price on request".
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $this->service([
            'name' => 'Tourism', 'name_ur' => 'سیاحت', 'slug' => 'tourism', 'icon' => 'map', 'scene' => 'nz', 'sort_order' => 1,
            'summary' => 'Visitor and family visas with a clean, complete document set.',
            'summary_ur' => 'وزٹ اور فیملی ویزا، مکمل اور صاف دستاویزات کے ساتھ۔',
            'body' => "Most visitor visas are refused for what is missing from the file, not for who is applying. We start with your reason for travel, your ties at home and your funds, and tell you plainly if the timing is wrong.\n\nThen we build the file with you: every form, letter and bank page in the order an officer reads it.",
            'body_ur' => 'زیادہ تر وزٹ ویزے درخواست گزار کی وجہ سے نہیں بلکہ نامکمل فائل کی وجہ سے مسترد ہوتے ہیں۔ ہم سفر کی وجہ، ملک سے تعلق اور فنڈز سے آغاز کرتے ہیں، اور وقت مناسب نہ ہو تو صاف بتا دیتے ہیں۔',
            'highlights' => ['Check of your travel history and funds', 'Application form filled and reviewed with you', 'Cover letter and itinerary', 'Document order and translation check'],
            'highlights_ur' => ['سفری ریکارڈ اور فنڈز کی جانچ', 'فارم آپ کے ساتھ مکمل اور چیک', 'کور لیٹر اور سفر کا منصوبہ', 'دستاویزات کی ترتیب اور ترجمے کی جانچ'],
            'meta_title' => 'Visitor and family visa help in Pakistan',
        ], [
            $this->package('Visit visa file', 'وزٹ ویزا فائل', 25000, '1 to 2 weeks', '1 سے 2 ہفتے', 1, true, 'One traveller who needs a complete, checked file.', ['Document checklist for your case', 'Form filling and review', 'Cover letter', 'Appointment guidance'], 'ایک مسافر جسے مکمل اور چیک شدہ فائل چاہیے۔', ['آپ کے کیس کی دستاویزات کی فہرست', 'فارم بھرنا اور چیک کرنا', 'کور لیٹر', 'اپائنٹمنٹ میں رہنمائی']),
            $this->package('Family visit', 'فیملی وزٹ', 60000, '2 to 3 weeks', '2 سے 3 ہفتے', 2, false, 'Up to four family members travelling together.', ['Everything in the visit visa file', 'One combined travel plan', 'Sponsor and invitation letters'], 'ایک ساتھ سفر کرنے والے چار افراد تک۔', ['وزٹ ویزا فائل کی تمام سہولتیں', 'سب کا ایک سفری منصوبہ', 'اسپانسر اور دعوت کے خطوط']),
        ]);

        $this->service([
            'name' => 'Study visa', 'name_ur' => 'اسٹڈی ویزا', 'slug' => 'study-visa', 'icon' => 'graduation', 'scene' => 'ie', 'sort_order' => 2,
            'summary' => 'Admissions and student visa filing for recognised institutions.',
            'summary_ur' => 'تسلیم شدہ اداروں میں داخلہ اور اسٹوڈنٹ ویزا کی درخواست۔',
            'body' => "A good study plan makes sense on paper: the course follows your education, the fees match your funds and the intake leaves time for the visa.\n\nWe match courses to your results and budget, prepare the admission file and then the visa file, so one does not weaken the other.",
            'body_ur' => 'اچھا اسٹڈی پلان وہ ہے جس میں کورس آپ کی تعلیم کے مطابق ہو، فیس آپ کے فنڈز کے مطابق ہو اور ویزا کے لیے وقت بھی ہو۔ ہم پہلے داخلہ فائل اور پھر ویزا فائل تیار کرتے ہیں۔',
            'highlights' => ['Course and institution shortlist', 'Admission application', 'Statement of purpose guidance', 'Funds and sponsor documents', 'Visa file and interview practice'],
            'highlights_ur' => ['کورس اور ادارے کا انتخاب', 'داخلے کی درخواست', 'اسٹیٹمنٹ آف پرپز میں رہنمائی', 'فنڈز اور اسپانسر کی دستاویزات', 'ویزا فائل اور انٹرویو کی تیاری'],
            'meta_title' => 'Study visa consultants in Pakistan',
        ], [
            $this->package('Admission only', 'صرف داخلہ', 40000, '3 to 6 weeks', '3 سے 6 ہفتے', 1, false, 'You need an offer letter and will file the visa later.', ['Shortlist of up to five courses', 'Application to three institutions', 'Offer letter follow-up'], 'آپ کو آفر لیٹر چاہیے، ویزا بعد میں۔', ['پانچ کورسز تک کا انتخاب', 'تین اداروں میں درخواست', 'آفر لیٹر کی پیروی']),
            $this->package('Admission and visa', 'داخلہ اور ویزا', 120000, '2 to 4 months', '2 سے 4 ماہ', 2, true, 'The whole route, from course choice to visa decision.', ['Everything in admission only', 'Statement of purpose review', 'Funds and sponsor file', 'Visa application', 'Mock interview'], 'کورس کے انتخاب سے ویزا کے فیصلے تک پورا سفر۔', ['صرف داخلہ کی تمام سہولتیں', 'اسٹیٹمنٹ آف پرپز کی جانچ', 'فنڈز اور اسپانسر فائل', 'ویزا درخواست', 'انٹرویو کی مشق']),
        ]);

        $immigration = $this->service([
            'name' => 'Immigration', 'name_ur' => 'امیگریشن', 'slug' => 'immigration', 'icon' => 'briefcase', 'scene' => 'au', 'sort_order' => 3,
            'summary' => 'Skilled and employer-sponsored work visas and residency pathways.',
            'summary_ur' => 'ہنرمند اور آجر کے ذریعے ورک ویزا اور رہائش کے راستے۔',
            'body' => "Work and residence visas are scored: age, education, experience, English and the offer you hold. The free check on this website shows where you stand today.\n\nIf the answer is strong, we build the file. If it is not yet, you get the list of what would change it, and we do not take your case until it does.",
            'body_ur' => 'ورک اور رہائشی ویزا پوائنٹس پر ملتے ہیں: عمر، تعلیم، تجربہ، انگریزی اور جاب آفر۔ اس ویب سائٹ کا مفت چیک بتاتا ہے کہ آج آپ کہاں کھڑے ہیں۔ ابھی اہل نہ ہوں تو ہم بتاتے ہیں کہ کیا بدلنا ہوگا۔',
            'highlights' => ['Points and eligibility assessment', 'Skills assessment guidance', 'Employer and job offer document check', 'Visa application and follow-up', 'Family members on the same file'],
            'highlights_ur' => ['پوائنٹس اور اہلیت کا جائزہ', 'اسکل اسیسمنٹ میں رہنمائی', 'آجر اور جاب آفر کی دستاویزات کی جانچ', 'ویزا درخواست اور پیروی', 'خاندان کے افراد اسی فائل میں'],
            'meta_title' => 'Work visa and immigration consultants in Pakistan',
        ], [
            $this->package('Eligibility report', 'اہلیت رپورٹ', 15000, '3 to 5 days', '3 سے 5 دن', 1, false, 'You want a written answer before spending more.', ['Review of your documents', 'Points calculation', 'Written report with next steps'], 'مزید خرچ سے پہلے تحریری جواب چاہیے۔', ['دستاویزات کا جائزہ', 'پوائنٹس کا حساب', 'اگلے اقدامات کے ساتھ تحریری رپورٹ']),
            $this->package('Work visa file', 'ورک ویزا فائل', 150000, '2 to 4 months', '2 سے 4 ماہ', 2, true, 'You hold a job offer from an approved employer.', ['Employer and offer check', 'Full document file', 'Visa application', 'Updates in the case tracker'], 'آپ کے پاس منظور شدہ آجر کی جاب آفر ہے۔', ['آجر اور آفر کی جانچ', 'مکمل دستاویزات کی فائل', 'ویزا درخواست', 'کیس ٹریکر میں اپ ڈیٹس']),
            $this->package('Skilled residence', 'ہنرمند رہائش', 280000, '6 to 12 months', '6 سے 12 ماہ', 3, false, 'You qualify on points for permanent residence.', ['Skills assessment file', 'Expression of interest', 'State nomination support', 'Residence application'], 'آپ پوائنٹس پر مستقل رہائش کے اہل ہیں۔', ['اسکل اسیسمنٹ فائل', 'ایکسپریشن آف انٹرسٹ', 'اسٹیٹ نامینیشن میں مدد', 'رہائش کی درخواست']),
        ]);

        $this->service([
            'name' => 'Citizenship', 'name_ur' => 'شہریت', 'slug' => 'citizenship', 'icon' => 'passport', 'scene' => 'us', 'sort_order' => 4,
            'summary' => 'Guidance on naturalisation and citizenship eligibility.',
            'summary_ur' => 'شہریت اور نیچرلائزیشن کی اہلیت پر رہنمائی۔',
            'body' => "Citizenship comes at the end of a long stay, and small gaps in travel or tax records can push it back by a year.\n\nWe count your days, check your records and prepare the application when the numbers are right.",
            'body_ur' => 'سفر یا ٹیکس کے ریکارڈ میں چھوٹی سی کمی شہریت کو ایک سال پیچھے کر سکتی ہے۔ ہم دن گنتے ہیں، ریکارڈ چیک کرتے ہیں اور وقت آنے پر درخواست تیار کرتے ہیں۔',
            'highlights' => ['Residence day count', 'Tax and travel record check', 'Application preparation', 'Citizenship test guidance'],
            'highlights_ur' => ['قیام کے دنوں کی گنتی', 'ٹیکس اور سفری ریکارڈ کی جانچ', 'درخواست کی تیاری', 'شہریت کے ٹیسٹ میں رہنمائی'],
            'meta_title' => 'Citizenship application guidance',
        ], [
            $this->package('Citizenship review', 'شہریت کا جائزہ', 35000, '1 to 2 weeks', '1 سے 2 ہفتے', 1, false, 'You live abroad and want to know when you can apply.', ['Day count and record check', 'Earliest application date', 'List of missing papers'], 'آپ بیرون ملک ہیں اور جاننا چاہتے ہیں کہ کب درخواست دے سکتے ہیں۔', ['دنوں کی گنتی اور ریکارڈ کی جانچ', 'درخواست کی جلد از جلد تاریخ', 'غائب کاغذات کی فہرست']),
        ]);

        // Visa programmes are work and residence routes, so their enquiries belong to immigration.
        Program::query()->whereNull('service_id')->update(['service_id' => $immigration->id]);
        Lead::query()->whereNull('service_id')->whereNotNull('program_id')->update(['service_id' => $immigration->id]);

        Post::query()->whereNull('category')->whereIn('slug', ['prepare-documents-work-visa', 'police-clearance-explained', 'five-visa-mistakes'])->update(['category' => 'Documents']);
        Post::query()->whereNull('category')->whereIn('slug', ['study-visa-timeline', 'ielts-vs-pte'])->update(['category' => 'Study']);
        Post::query()->whereNull('category')->whereIn('slug', ['points-based-migration', 'dependent-visas'])->update(['category' => 'Work and residence']);
    }

    /**
     * @param  array<string, mixed>  $service
     * @param  array<int, array<string, mixed>>  $packages
     */
    private function service(array $service, array $packages): Service
    {
        $record = Service::query()->firstOrCreate(['slug' => $service['slug']], $service);

        if ($record->wasRecentlyCreated) {
            $record->packages()->createMany($packages);
        }

        return $record;
    }

    /**
     * @param  array<int, string>  $features
     * @param  array<int, string>  $featuresUrdu
     * @return array<string, mixed>
     */
    private function package(string $name, string $urdu, int $price, string $duration, string $durationUrdu, int $order, bool $featured, string $summary, array $features, string $summaryUrdu, array $featuresUrdu): array
    {
        return [
            'name' => $name,
            'name_ur' => $urdu,
            'price' => config('app.sample_content') ? $price : null,
            'duration' => $duration,
            'duration_ur' => $durationUrdu,
            'sort_order' => $order,
            'is_featured' => $featured,
            'summary' => $summary,
            'summary_ur' => $summaryUrdu,
            'features' => $features,
            'features_ur' => $featuresUrdu,
        ];
    }
}
