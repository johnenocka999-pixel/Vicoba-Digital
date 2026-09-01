<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Loan;
use App\Models\Role;
use App\Models\TransactionLedger;
use App\Models\User;
use App\Repositories\LedgerRepository;
use App\Services\LedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HttpRouteTest extends TestCase
{
    use RefreshDatabase;

    protected User $chairperson;

    protected User $member;

    protected User $treasurer;

    protected Group $group;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        Role::create(['name' => 'chairperson', 'description' => 'Chairperson']);
        Role::create(['name' => 'treasurer', 'description' => 'Treasurer']);
        Role::create(['name' => 'secretary', 'description' => 'Secretary']);
        $this->chairperson = User::factory()->create(['is_active' => true]);
        $this->chairperson->roles()->attach(Role::where('name', 'chairperson')->first());
        $this->member = User::factory()->create(['is_active' => true]);
        $this->member->roles()->attach(Role::where('name', 'member')->first());
        $this->treasurer = User::factory()->create(['is_active' => true]);
        $this->treasurer->roles()->attach(Role::where('name', 'treasurer')->first());
        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        foreach ([$this->member, $this->chairperson, $this->treasurer] as $u) {
            $this->group->users()->attach($u->id, [
                'status' => 'active', 'joined_at' => now(), 'activated_at' => now()->subWeeks(8),
                'role_id' => $u->roles->first()->id,
            ]);
        }

        // Seed contributions so members have loan limit for loan tests
        \App\Models\Contribution::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 200000,
            'type' => 'weekly',
            'status' => 'confirmed',
            'transaction_date' => now(),
        ]);
    }

    public function test_login_page_loads(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->member)->get('/dashboard');
        $response->assertStatus(302);
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_chairperson_can_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->chairperson)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    public function test_member_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->member)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_create_contribution_via_http(): void
    {
        $response = $this->actingAs($this->treasurer)->post('/contributions', [
            'group_id' => $this->group->id,
            'amount' => 5000,
            'type' => 'weekly',
        ]);
        $response->assertRedirect('/contributions');
        $this->assertDatabaseHas('contributions', [
            'group_id' => $this->group->id,
            'amount' => 5000,
        ]);
    }

    public function test_apply_for_loan_via_http(): void
    {
        $response = $this->actingAs($this->member)->post('/loans', [
            'group_id' => $this->group->id,
            'amount' => 100000,
            'purpose' => 'Business',
            'guarantor_ids' => [$this->chairperson->id],
        ]);
        $response->assertRedirect('/loans');
        $this->assertDatabaseHas('loans', [
            'user_id' => $this->member->id,
            'amount' => 100000,
        ]);
        $this->assertDatabaseHas('loan_guarantors', [
            'loan_id' => Loan::where('user_id', $this->member->id)->latest()->first()->id,
            'user_id' => $this->chairperson->id,
            'status' => 'pending',
        ]);
    }

    public function test_approve_loan_via_post(): void
    {
        $ledgerRepo = new LedgerRepository(new TransactionLedger);
        $ledgerService = new LedgerService($ledgerRepo);
        $ledgerService->recordContribution($this->group->id, $this->member->id, 500000, 1);
        $loan = Loan::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 50000,
            'total_payable' => 55000,
            'interest_rate' => 10,
            'purpose' => 'Test',
            'status' => 'pending',
        ]);
        $response = $this->actingAs($this->chairperson)->post(route('loans.approve', $loan));
        $response->assertStatus(302);
        $this->assertEquals('approved', $loan->fresh()->status);
    }

    public function test_create_meeting_via_http(): void
    {
        $response = $this->actingAs($this->chairperson)->post('/meetings', [
            'group_id' => $this->group->id,
            'title' => 'Test Meeting',
            'meeting_date' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'location' => 'Room 1',
        ]);
        $response->assertStatus(302);
        $this->assertDatabaseHas('meetings', ['title' => 'Test Meeting']);
    }

    public function test_apply_fine_via_http(): void
    {
        $response = $this->actingAs($this->treasurer)->post('/fines', [
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'type' => 'late_contribution',
            'amount' => 2000,
            'reason' => 'Late payment',
        ]);
        $response->assertStatus(302);
        $this->assertDatabaseHas('fines', [
            'user_id' => $this->member->id,
            'amount' => 2000,
        ]);
    }

    public function test_ledger_page_loads(): void
    {
        $response = $this->actingAs($this->treasurer)->get('/ledger');
        $response->assertStatus(200);
    }

    public function test_notifications_page_loads(): void
    {
        $response = $this->actingAs($this->member)->get('/notifications');
        $response->assertStatus(200);
    }

    public function test_profile_page_loads(): void
    {
        $response = $this->actingAs($this->member)->get('/profile');
        $response->assertStatus(200);
    }

    public function test_forgot_password_page_loads(): void
    {
        $response = $this->get('/forgot-password');
        $response->assertStatus(200);
    }

    public function test_reset_password_page_loads(): void
    {
        $response = $this->get('/reset-password/fake-token');
        $response->assertStatus(200);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $inactive = User::factory()->create(['is_active' => false, 'password' => bcrypt('password')]);
        $response = $this->post('/login', ['email' => $inactive->email, 'password' => 'password']);
        $response->assertSessionHasErrors('email');
    }

    public function test_chairperson_user_index_loads(): void
    {
        $response = $this->actingAs($this->chairperson)->get('/admin/users');
        $response->assertStatus(200);
    }

    public function test_chairperson_group_index_loads(): void
    {
        $response = $this->actingAs($this->chairperson)->get('/admin/groups');
        $response->assertRedirect();
    }

    public function test_chairperson_role_index_loads(): void
    {
        $response = $this->actingAs($this->chairperson)->get('/admin/roles');
        $response->assertStatus(200);
    }
}
