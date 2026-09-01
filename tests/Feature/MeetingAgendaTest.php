<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Meeting;
use App\Models\MeetingActionTask;
use App\Models\MeetingAgendaItem;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MeetingAgendaTest extends TestCase
{
    use RefreshDatabase;

    protected User $secretary;

    protected User $member;

    protected Meeting $meeting;

    protected function setUp(): void
    {
        parent::setUp();
        Role::insert([
            ['name' => 'chairperson', 'description' => 'Chairperson'],
            ['name' => 'secretary', 'description' => 'Secretary'],
            ['name' => 'member', 'description' => 'Member'],
        ]);
        $this->secretary = User::factory()->create(['is_active' => true]);
        $this->secretary->roles()->attach(Role::where('name', 'secretary')->first());
        $this->member = User::factory()->create(['is_active' => true]);
        $this->member->roles()->attach(Role::where('name', 'member')->first());

        $group = Group::create([
            'name' => 'Test Group', 'description' => 'Test',
            'contribution_minimum' => 1000, 'social_fund_amount' => 500, 'interest_rate' => 10, 'status' => 'active',
        ]);
        foreach ([$this->secretary, $this->member] as $u) {
            GroupMember::create([
                'user_id' => $u->id, 'group_id' => $group->id,
                'status' => 'active', 'role_id' => Role::where('name', $u === $this->secretary ? 'secretary' : 'member')->first()->id, 'joined_at' => now(),
            ]);
        }

        $this->meeting = Meeting::create([
            'group_id' => $group->id,
            'title' => 'Weekly Meeting',
            'meeting_date' => now()->addHour(),
            'location' => 'Hall',
            'created_by' => $this->secretary->id,
            'status' => 'scheduled',
        ]);
    }

    public function test_secretary_can_add_agenda_item(): void
    {
        $this->actingAs($this->secretary);
        $response = $this->post(route('meetings.agenda.add', $this->meeting), [
            'title' => 'Review contributions',
            'duration_minutes' => 15,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('meeting_agenda_items', [
            'meeting_id' => $this->meeting->id,
            'title' => 'Review contributions',
            'order' => 1,
        ]);
    }

    public function test_agenda_item_status_can_be_updated(): void
    {
        $item = MeetingAgendaItem::create([
            'meeting_id' => $this->meeting->id,
            'title' => 'Old Business',
            'order' => 1,
        ]);
        $this->actingAs($this->secretary);
        $response = $this->put(route('meetings.agenda.update', $item), [
            'title' => 'Old Business',
            'status' => 'discussed',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('meeting_agenda_items', ['id' => $item->id, 'status' => 'discussed']);
    }

    public function test_secretary_can_add_action_task(): void
    {
        $this->actingAs($this->secretary);
        $response = $this->post(route('meetings.tasks.add', $this->meeting), [
            'title' => 'Prepare financial report',
            'assigned_to' => $this->member->id,
            'due_date' => now()->addWeek()->format('Y-m-d'),
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('meeting_action_tasks', [
            'meeting_id' => $this->meeting->id,
            'title' => 'Prepare financial report',
            'assigned_to' => $this->member->id,
            'status' => 'pending',
        ]);
    }

    public function test_action_task_status_update_notifies_assigned_user(): void
    {
        $task = MeetingActionTask::create([
            'meeting_id' => $this->meeting->id,
            'assigned_to' => $this->member->id,
            'title' => 'Follow up',
            'status' => 'pending',
        ]);
        $this->actingAs($this->secretary);
        $this->put(route('meetings.tasks.update', $task), [
            'title' => 'Follow up',
            'status' => 'completed',
        ]);
        $this->assertDatabaseHas('meeting_action_tasks', ['id' => $task->id, 'status' => 'completed']);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->member->id,
            'type' => 'success',
        ]);
    }

    public function test_agenda_item_can_be_removed(): void
    {
        $item = MeetingAgendaItem::create([
            'meeting_id' => $this->meeting->id,
            'title' => 'Remove me',
            'order' => 1,
        ]);
        $this->actingAs($this->secretary);
        $this->delete(route('meetings.agenda.remove', $item));
        $this->assertDatabaseMissing('meeting_agenda_items', ['id' => $item->id]);
    }
}
