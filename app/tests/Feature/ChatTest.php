<?php

namespace Tests\Feature;

use App\Events\ChatMessageSent;
use App\Models\ChatConversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Tests\TestCase;

class ChatTest extends TestCase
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

    /**
     * @return array<string, string>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ayesha Khan',
            'phone' => '03001234567',
            'message' => 'I want to study in Australia.',
            'started_from' => '/study-australia',
            'website' => '',
        ], $overrides);
    }

    private function startConversation(): ChatConversation
    {
        $this->postJson('/chat/start', $this->payload())->assertCreated();

        return ChatConversation::query()->firstOrFail();
    }

    public function test_starting_a_chat_creates_conversation_lead_and_message(): void
    {
        $response = $this->postJson('/chat/start', $this->payload());

        $response->assertCreated()->assertJsonStructure(['uuid', 'messages']);

        $this->assertDatabaseHas('chat_conversations', [
            'visitor_name' => 'Ayesha Khan',
            'status' => 'open',
        ]);

        $this->assertDatabaseHas('leads', ['source' => 'chat', 'phone' => '03001234567']);

        $this->assertDatabaseHas('chat_messages', [
            'sender' => 'visitor',
            'body' => 'I want to study in Australia.',
        ]);

        $this->assertNotNull(ChatConversation::query()->firstOrFail()->lead_id);
    }

    public function test_a_visitor_can_send_and_poll_messages(): void
    {
        $uuid = $this->startConversation()->uuid;

        $this->postJson("/chat/{$uuid}/messages", ['body' => 'Following up please'])
            ->assertCreated()
            ->assertJsonPath('message.sender', 'visitor');

        $this->getJson("/chat/{$uuid}/messages")
            ->assertOk()
            ->assertJsonStructure(['status', 'messages'])
            ->assertJsonPath('status', 'open');

        $this->assertDatabaseHas('chat_messages', ['body' => 'Following up please']);
    }

    public function test_an_unknown_or_invalid_uuid_returns_404(): void
    {
        $this->getJson('/chat/not-a-uuid/messages')->assertNotFound();
        $this->getJson('/chat/'.Str::uuid().'/messages')->assertNotFound();
    }

    public function test_the_honeypot_field_blocks_starting_a_chat(): void
    {
        $this->postJson('/chat/start', $this->payload(['website' => 'http://spam.example']))
            ->assertStatus(422);

        $this->assertDatabaseCount('chat_conversations', 0);
    }

    public function test_guests_are_redirected_from_the_admin_chat(): void
    {
        $this->get('/admin/chat')->assertRedirect('/admin/login');
    }

    public function test_an_admin_can_reply_to_a_conversation(): void
    {
        $conversation = $this->startConversation();
        $this->actingAs($this->owner());

        $this->postJson("/admin/chat/{$conversation->id}/reply", ['body' => 'Sure, tell me more.'])
            ->assertOk()
            ->assertJsonPath('message.sender', 'staff');

        $this->assertDatabaseHas('chat_messages', [
            'conversation_id' => $conversation->id,
            'sender' => 'staff',
            'body' => 'Sure, tell me more.',
        ]);

        // Replying clears the unread badge.
        $this->assertSame(0, $conversation->refresh()->unread_count);
    }

    public function test_opening_a_conversation_marks_it_read(): void
    {
        $conversation = $this->startConversation();

        $this->postJson("/chat/{$conversation->uuid}/messages", ['body' => 'Another message'])->assertCreated();
        $this->assertTrue($conversation->refresh()->unread_count > 0);

        $this->actingAs($this->owner());
        $this->get("/admin/chat/{$conversation->id}")->assertOk();

        $this->assertDatabaseHas('chat_conversations', ['id' => $conversation->id, 'unread_count' => 0]);
    }

    public function test_an_admin_can_close_a_conversation(): void
    {
        $conversation = $this->startConversation();
        $this->actingAs($this->owner());

        $this->post("/admin/chat/{$conversation->id}/close")->assertRedirect();

        $this->assertDatabaseHas('chat_conversations', ['id' => $conversation->id, 'status' => 'closed']);
        $this->assertDatabaseHas('activity_logs', ['action' => 'chat.closed']);
    }

    public function test_a_message_event_is_dispatched(): void
    {
        Event::fake([ChatMessageSent::class]);

        $this->postJson('/chat/start', $this->payload())->assertCreated();

        Event::assertDispatched(ChatMessageSent::class);
    }

    public function test_the_home_page_embeds_the_widget_without_a_csrf_token(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('data-gg-chat', false);
        $response->assertDontSee('name="csrf-token"', false);
    }
}
