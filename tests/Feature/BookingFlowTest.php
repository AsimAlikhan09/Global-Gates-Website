<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_booking_creates_a_lead_and_consultation(): void
    {
        $this->post('/book', [
            'name' => 'Booking Test',
            'phone' => '+92 300 7654321',
            'email' => 'booking@example.com',
            'date' => now()->addDays(3)->toDateString(),
            'time' => '10:00',
            'mode' => 'online',
            'message' => 'Please advise on the process.',
            'consent' => '1',
        ])->assertRedirect(route('booking.create'));

        $lead = Lead::query()->where('phone', '+92 300 7654321')->firstOrFail();

        $this->assertSame('booking', $lead->source);
        $this->assertDatabaseHas('consultations', ['lead_id' => $lead->id, 'mode' => 'online']);
        $this->assertSame(1, Consultation::query()->where('lead_id', $lead->id)->count());
    }

    public function test_contact_form_creates_a_lead(): void
    {
        $this->post('/contact', [
            'name' => 'Contact Test',
            'phone' => '+92 300 1112223',
            'email' => 'contact@example.com',
            'message' => 'I would like more information.',
            'consent' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', ['phone' => '+92 300 1112223', 'source' => 'contact']);
    }
}
