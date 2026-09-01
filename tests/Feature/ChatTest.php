<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $member;
    protected User $member2;
    protected User $chairperson;
    protected Group $group;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        Role::create(['name' => 'chairperson', 'description' => 'Chairperson']);

        $this->member = User::factory()->create();
        $this->member->roles()->attach(Role::where('name', 'member')->first());

        $this->member2 = User::factory()->create();
        $this->member2->roles()->attach(Role::where('name', 'member')->first());

        $this->chairperson = User::factory()->create();
        $this->chairperson->roles()->attach(Role::where('name', 'chairperson')->first());

        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);

        foreach ([$this->member, $this->member2, $this->chairperson] as $user) {
            $this->group->users()->attach($user->id, [
                'status' => 'active',
                'joined_at' => now(),
                'role_id' => $user->roles->first()->id,
            ]);
        }

        Cache::forget('default_group');
    }

    public function test_member_can_view_chat_page()
    {
        $response = $this->actingAs($this->member)->get(route('chat.index'));

        $response->assertStatus(200);
        $response->assertSee(__('messages.group_chat'));
    }

    public function test_member_can_send_message()
    {
        $response = $this->actingAs($this->member)->post(route('chat.store'), [
            'message' => 'Hello everyone!',
        ]);

        $response->assertRedirect(route('chat.index'));
        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $this->member->id,
            'group_id' => $this->group->id,
            'message' => 'Hello everyone!',
        ]);
    }

    public function test_member_can_send_message_via_json()
    {
        $response = $this->actingAs($this->member)->postJson(route('chat.store'), [
            'message' => 'Hello via JSON!',
        ]);

        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $this->member->id,
            'message' => 'Hello via JSON!',
        ]);
    }

    public function test_chat_messages_show_on_index()
    {
        ChatMessage::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'message' => 'Test message',
        ]);

        $response = $this->actingAs($this->member2)->get(route('chat.index'));

        $response->assertStatus(200);
        $response->assertSee('Test message');
    }

    public function test_fetch_returns_new_messages()
    {
        $existing = ChatMessage::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'message' => 'Old message',
        ]);

        $response = $this->actingAs($this->member2)->getJson(route('chat.fetch', ['after' => $existing->id]));

        $response->assertJson(['messages' => []]);

        ChatMessage::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member2->id,
            'message' => 'New message',
        ]);

        $response = $this->actingAs($this->member2)->getJson(route('chat.fetch', ['after' => $existing->id]));

        $response->assertJsonCount(1, 'messages');
        $response->assertJsonPath('messages.0.message', 'New message');
    }

    public function test_validation_requires_message()
    {
        $response = $this->actingAs($this->member)->postJson(route('chat.store'), [
            'message' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('message');
    }
}
