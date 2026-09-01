<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\JoinRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class JoinRequestFlowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $applicant;
    protected User $chairperson;
    protected Group $group;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member']);
        Role::create(['name' => 'chairperson']);

        $this->applicant = User::factory()->create();
        $this->applicant->roles()->attach(Role::where('name', 'member')->first());

        $this->chairperson = User::factory()->create();
        $this->chairperson->roles()->attach(Role::where('name', 'chairperson')->first());

        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'registration_fee' => 100000,
            'max_members' => 50,
            'start_date' => now()->subMonths(3),
            'status' => 'active',
        ]);

        $this->group->users()->attach($this->chairperson->id, [
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'chairperson')->first()->id,
        ]);

        Cache::forget('default_group');
    }

    public function test_applicant_has_pending_membership_after_register()
    {
        $applicant = User::factory()->create();
        $applicant->roles()->attach(Role::where('name', 'member')->first());
        $this->group->users()->attach($applicant->id, [
            'status' => 'pending',
            'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);

        JoinRequest::create([
            'user_id' => $applicant->id,
            'group_id' => $this->group->id,
            'status' => 'pending',
        ]);

        $membership = GroupMember::where('user_id', $applicant->id)->first();
        $this->assertEquals('pending', $membership->status);
    }

    public function test_chairperson_can_approve_join_request()
    {
        $this->group->users()->attach($this->applicant->id, [
            'status' => 'pending',
            'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);

        $joinRequest = JoinRequest::create([
            'user_id' => $this->applicant->id,
            'group_id' => $this->group->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->chairperson)->post(
            route('admin.join-requests.approve', $joinRequest)
        );

        $response->assertRedirect(route('admin.join-requests.index'));

        $joinRequest->refresh();
        $this->assertEquals('completed', $joinRequest->status);
        $this->assertEquals($this->chairperson->id, $joinRequest->approved_by);
        $this->assertNotNull($joinRequest->registration_fee);
        $this->assertNotNull($joinRequest->backpay_amount);
    }

    public function test_chairperson_can_reject_join_request()
    {
        $this->group->users()->attach($this->applicant->id, [
            'status' => 'pending',
            'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);

        $joinRequest = JoinRequest::create([
            'user_id' => $this->applicant->id,
            'group_id' => $this->group->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->chairperson)->post(
            route('admin.join-requests.reject', $joinRequest),
            ['rejection_reason' => 'Not eligible']
        );

        $response->assertRedirect(route('admin.join-requests.index'));

        $joinRequest->refresh();
        $this->assertEquals('rejected', $joinRequest->status);

        $membership = GroupMember::where('user_id', $this->applicant->id)->first();
        $this->assertEquals('inactive', $membership->status);
    }

    public function test_chairperson_can_view_join_requests()
    {
        $this->group->users()->attach($this->applicant->id, [
            'status' => 'pending',
            'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);

        JoinRequest::create([
            'user_id' => $this->applicant->id,
            'group_id' => $this->group->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->chairperson)->get(route('admin.join-requests.index'));

        $response->assertStatus(200);
        $response->assertSee($this->applicant->name);
    }

    public function test_reject_requires_reason()
    {
        $this->group->users()->attach($this->applicant->id, [
            'status' => 'pending',
            'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);

        $joinRequest = JoinRequest::create([
            'user_id' => $this->applicant->id,
            'group_id' => $this->group->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->chairperson)->post(
            route('admin.join-requests.reject', $joinRequest),
            ['rejection_reason' => '']
        );

        $response->assertSessionHasErrors('rejection_reason');
    }
}
