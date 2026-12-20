<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function owner(): User
    {
        return User::query()->where('email', 'admin@globalgates.test')->firstOrFail();
    }

    public function test_login_page_renders(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_the_owner_can_log_in(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@globalgates.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_every_admin_index_page_and_datatable_returns_ok(): void
    {
        $this->actingAs($this->owner());

        $pages = [
            '/admin',
            '/admin/leads', '/admin/consultations', '/admin/cases', '/admin/case-stages',
            '/admin/countries', '/admin/programs', '/admin/eligibility-forms',
            '/admin/posts', '/admin/stories', '/admin/faqs', '/admin/activity-logs', '/admin/users',
        ];

        $tables = [
            '/admin/leads/datatable', '/admin/consultations/datatable', '/admin/cases/datatable',
            '/admin/case-stages/datatable', '/admin/countries/datatable', '/admin/programs/datatable',
            '/admin/eligibility-forms/datatable', '/admin/posts/datatable', '/admin/stories/datatable',
            '/admin/faqs/datatable', '/admin/activity-logs/datatable', '/admin/users/datatable',
        ];

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }

        foreach ($tables as $table) {
            $this->getJson($table)->assertOk();
        }
    }

    public function test_an_owner_can_create_a_user(): void
    {
        $this->actingAs($this->owner());

        $this->post('/admin/users', [
            'name' => 'New Manager',
            'email' => 'manager@globalgates.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'manager',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'manager@globalgates.test', 'role' => 'manager']);
    }
}
