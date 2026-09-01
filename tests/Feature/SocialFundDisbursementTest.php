<?php

namespace Tests\Feature;

use App\Models\Contribution;
use App\Models\Group;
use App\Models\Role;
use App\Models\SocialFundDisbursement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SocialFundDisbursementTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $member;
    protected User $chairperson;
    protected User $treasurer;
    protected Group $group;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member']);
        Role::create(['name' => 'chairperson']);
        Role::create(['name' => 'treasurer']);

        $this->member = User::factory()->create();
        $this->member->roles()->attach(Role::where('name', 'member')->first());

        $this->chairperson = User::factory()->create();
        $this->chairperson->roles()->attach(Role::where('name', 'chairperson')->first());

        $this->treasurer = User::factory()->create();
        $this->treasurer->roles()->attach(Role::where('name', 'treasurer')->first());

        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);

        foreach ([$this->member, $this->chairperson, $this->treasurer] as $user) {
            $this->group->users()->attach($user->id, [
                'status' => 'active',
                'joined_at' => now(),
                'role_id' => $user->roles->first()->id,
            ]);
        }

        Cache::forget('default_group');
    }

    public function test_member_can_create_disbursement_request()
    {
        $response = $this->actingAs($this->member)->post(route('social-fund.disbursements.store'), [
            'amount' => 5000,
            'purpose' => 'Medical emergency',
            'description' => 'Hospital bill payment',
        ]);

        $response->assertRedirect(route('social-fund.disbursements.index'));
        $this->assertDatabaseHas('social_fund_disbursements', [
            'user_id' => $this->member->id,
            'amount' => 5000,
            'purpose' => 'Medical emergency',
            'status' => 'pending',
        ]);
    }

    public function test_chairperson_can_approve_request()
    {
        Contribution::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'type' => 'social_fund',
            'amount' => 20000,
            'status' => 'confirmed',
            'transaction_date' => now(),
        ]);

        $disbursement = SocialFundDisbursement::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 5000,
            'purpose' => 'School fees',
            'description' => 'Term fees',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->chairperson)->post(route('social-fund.disbursements.approve', $disbursement));

        $response->assertRedirect(route('social-fund.disbursements.index'));
        $this->assertDatabaseHas('social_fund_disbursements', [
            'id' => $disbursement->id,
            'status' => 'approved',
            'approved_by' => $this->chairperson->id,
        ]);
    }

    public function test_treasurer_can_disburse_approved_request()
    {
        $disbursement = SocialFundDisbursement::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 5000,
            'purpose' => 'School fees',
            'description' => 'Term fees',
            'status' => 'approved',
            'approved_by' => $this->chairperson->id,
            'approved_at' => now(),
        ]);

        $response = $this->actingAs($this->treasurer)->post(route('social-fund.disbursements.disburse', $disbursement));

        $response->assertRedirect(route('social-fund.disbursements.index'));
        $this->assertDatabaseHas('social_fund_disbursements', [
            'id' => $disbursement->id,
            'status' => 'disbursed',
            'disbursed_by' => $this->treasurer->id,
        ]);
    }

    public function test_chairperson_can_reject_request()
    {
        $disbursement = SocialFundDisbursement::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 5000,
            'purpose' => 'School fees',
            'description' => 'Term fees',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->chairperson)->post(
            route('social-fund.disbursements.reject', $disbursement),
            ['rejection_reason' => 'Insufficient social fund balance']
        );

        $response->assertRedirect(route('social-fund.disbursements.index'));
        $this->assertDatabaseHas('social_fund_disbursements', [
            'id' => $disbursement->id,
            'status' => 'rejected',
            'rejected_by' => $this->chairperson->id,
            'rejection_reason' => 'Insufficient social fund balance',
        ]);
    }

    public function test_member_can_view_own_disbursements()
    {
        SocialFundDisbursement::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 5000,
            'purpose' => 'Fees',
            'description' => 'Term fees',
            'status' => 'pending',
        ]);

        $otherMember = User::factory()->create();
        $otherMember->roles()->attach(Role::where('name', 'member')->first());
        $this->group->users()->attach($otherMember->id, [
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
        SocialFundDisbursement::create([
            'group_id' => $this->group->id,
            'user_id' => $otherMember->id,
            'amount' => 3000,
            'purpose' => 'Medical',
            'description' => 'Hospital',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->member)->get(route('social-fund.disbursements.index'));

        $response->assertStatus(200);
        $response->assertSee('Fees');
        $response->assertSee('Medical');
    }

    public function test_disbursement_validation_requires_amount()
    {
        $response = $this->actingAs($this->member)->post(route('social-fund.disbursements.store'), [
            'amount' => '',
            'purpose' => 'Test',
            'description' => 'Test desc',
        ]);

        $response->assertSessionHasErrors('amount');
    }

    public function test_approve_fails_without_social_fund_balance()
    {
        $disbursement = SocialFundDisbursement::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 999999,
            'purpose' => 'Large request',
            'description' => 'No funds available',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->chairperson)->post(route('social-fund.disbursements.approve', $disbursement));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('social_fund_disbursements', [
            'id' => $disbursement->id,
            'status' => 'pending',
        ]);
    }

    public function test_disburse_fails_if_not_approved()
    {
        $disbursement = SocialFundDisbursement::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 5000,
            'purpose' => 'Test',
            'description' => 'Test desc',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->treasurer)->post(route('social-fund.disbursements.disburse', $disbursement));

        $response->assertSessionHas('error');
    }
}
