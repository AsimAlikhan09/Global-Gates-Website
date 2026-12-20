<?php

namespace Tests\Feature;

use App\Jobs\NotifyAdminOfLeadJob;
use App\Models\EligibilityForm;
use App\Models\Lead;
use App\Models\Package;
use App\Models\Post;
use App\Models\Program;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class EnquiryFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function enquiry(array $extra = []): array
    {
        return $extra + ['name' => 'Aisha Noor', 'phone' => '0300 5550000', 'message' => 'Please call me.', 'consent' => '1'];
    }

    private function admin(string $role = 'owner'): User
    {
        return User::query()->create(['name' => 'Office', 'email' => $role.'@office.test', 'password' => 'secret-pass-1', 'role' => $role]);
    }

    public function test_services_and_packages_come_from_the_database(): void
    {
        $service = Service::query()->where('slug', 'study-visa')->firstOrFail();
        $service->packages()->firstOrFail()->update(['name' => 'Renamed package']);

        $this->get('/services')->assertOk()->assertSee('Renamed package');
        $this->get('/services/study-visa')->assertOk()->assertSee('Renamed package')->assertSee('"@type":"Service"', false);

        $service->update(['is_active' => false]);

        $this->get('/services/study-visa')->assertNotFound();
        $this->get('/services')->assertDontSee('Renamed package');
    }

    public function test_an_enquiry_records_its_package_and_finds_the_service(): void
    {
        Bus::fake([NotifyAdminOfLeadJob::class]);
        $package = Package::query()->firstOrFail();

        $this->post('/contact', $this->enquiry(['package_id' => $package->id]))->assertSessionHasNoErrors()->assertRedirect();

        $lead = Lead::query()->latest('id')->firstOrFail();
        $this->assertSame($package->id, $lead->package_id);
        $this->assertSame($package->service_id, $lead->service_id);
        Bus::assertDispatchedAfterResponse(NotifyAdminOfLeadJob::class);

        $this->actingAs($this->admin())->get(route('admin.leads.show', $lead))->assertOk()->assertSee($package->name);
        $this->actingAs(User::query()->firstOrFail())
            ->getJson(route('admin.leads.datatable', ['package_id' => $package->id]))
            ->assertOk()->assertJsonPath('data.0.package_name', $package->name);
    }

    public function test_a_package_of_another_service_is_refused(): void
    {
        $package = Package::query()->firstOrFail();
        $other = Service::query()->whereKeyNot($package->service_id)->firstOrFail();

        $this->post('/contact', $this->enquiry(['service_id' => $other->id, 'package_id' => $package->id]))->assertSessionHasErrors('package_id');
    }

    public function test_programme_enquiries_are_filed_under_immigration(): void
    {
        $this->post('/book', $this->enquiry([
            'program_id' => Program::query()->value('id'), 'date' => now('Asia/Karachi')->addDays(4)->toDateString(), 'time' => '11:00', 'mode' => 'online',
        ]))->assertSessionHasNoErrors();

        $this->assertSame('immigration', Lead::query()->latest('id')->firstOrFail()->service->slug);
    }

    public function test_a_taken_slot_is_listed_and_cannot_be_booked_twice(): void
    {
        $slot = ['date' => now('Asia/Karachi')->addDays(5)->toDateString(), 'time' => '12:00', 'mode' => 'online'];

        $this->post('/book', $this->enquiry($slot))->assertSessionHasNoErrors();
        $this->getJson('/book/slots?date='.$slot['date'].'&mode=online')->assertOk()->assertJsonPath('taken', ['12:00']);
        $this->getJson('/book/slots?date='.$slot['date'].'&mode=office')->assertJsonPath('taken', []);
        $this->post('/book', $this->enquiry($slot))->assertSessionHasErrors('slot_at');
    }

    public function test_bots_and_bad_phone_numbers_are_turned_away(): void
    {
        $this->post('/contact', $this->enquiry(['website' => 'https://spam.test']))->assertSessionHasErrors('website');
        $this->post('/contact', $this->enquiry(['phone' => 'abc']))->assertSessionHasErrors('phone');
    }

    public function test_the_office_can_run_a_lead_from_start_to_archive(): void
    {
        $owner = $this->admin();
        $service = Service::query()->firstOrFail();

        $this->actingAs($owner)->post(route('admin.leads.store'), [
            'name' => 'Walk In', 'phone' => '0301 2223334', 'source' => 'phone', 'status' => 'new', 'service_id' => $service->id, 'message' => 'Asked by phone',
        ])->assertSessionHasNoErrors();

        $lead = Lead::query()->where('name', 'Walk In')->firstOrFail();

        $this->patch(route('admin.leads.update', $lead), ['status' => 'contacted'])->assertSessionHasNoErrors();
        $this->patch(route('admin.leads.update', $lead), ['assigned_to' => $owner->id])->assertSessionHasNoErrors();
        $this->post(route('admin.leads.notes.store', $lead), ['note' => 'Call again', 'follow_up_at' => today()->toDateString()]);
        $this->get(route('admin.leads.show', $lead))->assertOk()->assertSee('moved it from new to contacted')->assertSee('Mark as done');
        $this->patch(route('admin.leads.notes.done', [$lead, $lead->notes()->first()]))->assertRedirect();
        $this->assertNotNull($lead->notes()->first()->completed_at);

        $this->get(route('admin.leads.edit', $lead))->assertOk();
        $this->delete(route('admin.leads.destroy', $lead))->assertSessionHasNoErrors();
        $this->assertSoftDeleted($lead);
    }

    public function test_export_holds_the_filtered_leads_and_neutralises_formulas(): void
    {
        $this->post('/contact', $this->enquiry(['name' => '=HYPERLINK("x")', 'service_id' => Service::query()->where('slug', 'citizenship')->value('id')]));

        $csv = $this->actingAs($this->admin())->get(route('admin.leads.export', ['service_id' => Service::query()->where('slug', 'citizenship')->value('id')]))->assertOk()->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString('Ali Raza', $csv);
        $this->actingAs($this->admin('staff'))->get(route('admin.leads.export'))->assertForbidden();
    }

    public function test_every_new_admin_page_opens_and_saves(): void
    {
        $this->actingAs($this->admin());

        $this->get(route('admin.services.index'))->assertOk();
        $this->get(route('admin.services.edit', Service::query()->first()))->assertOk();
        $this->getJson(route('admin.services.datatable'))->assertOk()->assertJsonCount(4, 'data');
        $this->getJson(route('admin.packages.datatable', ['sort_by' => 'leads_total']))->assertOk();
        $this->get(route('admin.packages.create'))->assertOk();
        $this->get(route('admin.packages.edit', Package::query()->first()))->assertOk();
        $this->get(route('admin.team.create'))->assertOk();
        $this->getJson(route('admin.team.datatable'))->assertOk();
        $this->get(route('admin.settings.index'))->assertOk();
        $this->get(route('admin.leads.create'))->assertOk();
        $this->get(route('admin.cases.create', ['lead' => Lead::query()->first()]))->assertOk();
        $this->get(route('admin.programs.edit', Program::query()->first()))->assertOk();
        $this->getJson(route('admin.stories.datatable', ['published' => 'yes']))->assertOk();
        $this->getJson(route('admin.posts.datatable', ['state' => 'draft']))->assertOk()->assertJsonCount(0, 'data');

        $this->post(route('admin.services.store'), [
            'name' => 'Family reunion', 'summary' => 'Bring your family.', 'icon' => 'users', 'scene' => 'nz', 'highlights' => "One\n\nTwo", 'is_active' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertSame(['One', 'Two'], Service::query()->where('slug', 'family-reunion')->firstOrFail()->highlights);
        $this->get('/services/family-reunion')->assertOk();

        $this->post(route('admin.packages.store'), [
            'service_id' => Service::query()->where('slug', 'family-reunion')->value('id'), 'name' => 'Starter', 'currency' => 'PKR', 'features' => 'A', 'is_active' => '1',
        ])->assertSessionHasNoErrors();
        $this->get('/services/family-reunion')->assertSee('Starter')->assertSee(__('site.price_on_request'));
    }

    public function test_settings_change_the_website(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), [
            'company_name' => 'Global Gates', 'license_number' => 'LIC-9', 'phone' => '+92 42 1234567', 'whatsapp' => '923001234567', 'email' => 'office@example.com', 'address' => 'New Address Road',
        ])->assertSessionHasNoErrors();

        $this->get('/contact')->assertSee('New Address Road');
    }

    public function test_blog_drafts_covers_and_categories(): void
    {
        $this->actingAs($this->admin())->post(route('admin.posts.store'), [
            'title' => 'Draft guide', 'body' => '<p onclick="x()">Hello</p><script>alert(1)</script>', 'category' => 'Study', 'cover' => UploadedFile::fake()->image('c.jpg', 1200, 700),
        ])->assertSessionHasNoErrors();

        $post = Post::query()->where('slug', 'draft-guide')->firstOrFail();
        $this->assertStringNotContainsString('onclick', $post->body);
        $this->assertStringNotContainsString('script', $post->body);
        $this->assertFileExists(public_path($post->cover));

        $this->get('/blog/draft-guide')->assertNotFound();
        $this->get(route('admin.posts.preview', $post))->assertOk()->assertSee('Hello')->assertSee('noindex');
        $this->get('/blog?category=Study')->assertOk()->assertDontSee('Draft guide')->assertDontSee('Police clearance certificates explained');

        $this->delete(route('admin.posts.destroy', $post));
        $this->assertFileDoesNotExist(public_path($post->cover));
    }

    public function test_changing_an_answered_form_makes_a_new_version(): void
    {
        $form = EligibilityForm::query()->where('program_id', Program::query()->where('slug', 'aewv')->value('id'))->where('is_active', true)->firstOrFail();
        $question = [['key' => 'age', 'label' => 'Your age', 'type' => 'select', 'weight' => 100, 'sort_order' => 1, 'options' => ['18-30', '31+'], 'rules' => ['qualifying' => ['18-30']]]];

        $this->actingAs($this->admin())->get(route('admin.eligibility-forms.edit', $form))->assertOk();
        $this->put(route('admin.eligibility-forms.update', $form), ['program_id' => $form->program_id, 'is_active' => '1', 'fields' => json_encode($question)])->assertSessionHasNoErrors();

        $this->assertGreaterThan(1, $form->fields()->count());
        $this->assertFalse($form->fresh()->is_active);
        $this->assertSame(1, EligibilityForm::query()->where('program_id', $form->program_id)->where('is_active', true)->count());
        $this->get('/eligibility/aewv')->assertOk()->assertSee('Your age');
    }

    public function test_managers_cannot_touch_owners_and_a_blank_password_is_kept(): void
    {
        $owner = User::query()->where('role', 'owner')->firstOrFail();
        $this->actingAs($this->admin('manager'))->delete(route('admin.users.destroy', $owner))->assertSessionHasErrors('role');

        $hash = $owner->password;
        $this->actingAs($owner)->put(route('admin.users.update', $owner), ['name' => 'New Name', 'email' => $owner->email, 'role' => 'owner', 'password' => ''])->assertSessionHasNoErrors();
        $this->assertSame($hash, $owner->fresh()->password);
        $this->assertSame('New Name', $owner->fresh()->name);
    }

    public function test_search_engines_see_both_languages(): void
    {
        $this->get('/about')->assertSee('hreflang="ur" href="http://localhost/ur/about"', false);
        $this->get('http://localhost/ur/about')->assertSee('rel="canonical" href="http://localhost/ur/about"', false)->assertSee('href="http://localhost/ur/services"', false);
        $this->get('http://localhost/ur/services/immigration')->assertOk()->assertSee('امیگریشن');
        $this->get('http://localhost/sitemap.xml')->assertOk()->assertSee('/services/immigration')->assertSee('/ur/services/immigration');
        $this->assertNotFalse(simplexml_load_string($this->get('/sitemap.xml')->getContent()));
    }
}
