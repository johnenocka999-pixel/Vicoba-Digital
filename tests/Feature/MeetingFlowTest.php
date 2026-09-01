<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Group;
use App\Models\Meeting;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MeetingFlowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $member;

    protected User $secretary;

    protected Group $group;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        Role::create(['name' => 'secretary', 'description' => 'Secretary']);
        $this->member = User::factory()->create();
        $this->member->roles()->attach(Role::where('name', 'member')->first());
        $this->secretary = User::factory()->create();
        $this->secretary->roles()->attach(Role::where('name', 'secretary')->first());
        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        $this->group->users()->attach($this->member->id, [
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
        $this->group->users()->attach($this->secretary->id, [
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'secretary')->first()->id,
        ]);
    }

    public function test_create_meeting(): void
    {
        $meeting = Meeting::create([
            'group_id' => $this->group->id,
            'title' => 'Weekly Meeting',
            'meeting_date' => now()->addDay(),
            'location' => 'Hall A',
            'created_by' => $this->secretary->id,
            'status' => 'scheduled',
        ]);
        $this->assertDatabaseHas('meetings', [
            'id' => $meeting->id,
            'title' => 'Weekly Meeting',
            'status' => 'scheduled',
        ]);
    }

    public function test_record_attendance(): void
    {
        $meeting = Meeting::create([
            'group_id' => $this->group->id,
            'title' => 'Attendance Test',
            'meeting_date' => now()->addDay(),
            'created_by' => $this->secretary->id,
            'status' => 'scheduled',
        ]);
        Attendance::create([
            'meeting_id' => $meeting->id,
            'user_id' => $this->member->id,
            'status' => 'present',
        ]);
        $this->assertDatabaseHas('attendance', [
            'meeting_id' => $meeting->id,
            'user_id' => $this->member->id,
            'status' => 'present',
        ]);
        $this->assertEquals(1, $meeting->attendances()->count());
    }

    public function test_complete_meeting_with_minutes(): void
    {
        $meeting = Meeting::create([
            'group_id' => $this->group->id,
            'title' => 'Complete Meeting',
            'meeting_date' => now()->subDay(),
            'created_by' => $this->secretary->id,
            'status' => 'scheduled',
        ]);
        $meeting->update([
            'minutes' => 'Discussed contributions and loans.',
            'status' => 'completed',
        ]);
        $this->assertDatabaseHas('meetings', [
            'id' => $meeting->id,
            'status' => 'completed',
            'minutes' => 'Discussed contributions and loans.',
        ]);
    }

    public function test_meeting_belongs_to_group(): void
    {
        $meeting = Meeting::create([
            'group_id' => $this->group->id,
            'title' => 'Group Meeting',
            'meeting_date' => now()->addDay(),
            'created_by' => $this->secretary->id,
            'status' => 'scheduled',
        ]);
        $this->assertEquals($this->group->id, $meeting->group_id);
        $this->assertTrue($meeting->group->is($this->group));
    }

    public function test_export_pdf(): void
    {
        $meeting = Meeting::create([
            'group_id' => $this->group->id,
            'title' => 'PDF Test Meeting',
            'meeting_date' => now()->subDay(),
            'created_by' => $this->secretary->id,
            'status' => 'completed',
            'minutes' => 'Test minutes content.',
        ]);
        $response = $this->actingAs($this->secretary)->get(route('meetings.export-pdf', $meeting));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }
}
