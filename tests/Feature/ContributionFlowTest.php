<?php

namespace Tests\Feature;

use App\Models\Contribution;
use App\Models\Group;
use App\Models\Role;
use App\Models\TransactionLedger;
use App\Models\User;
use App\Repositories\ContributionRepository;
use App\Services\ContributionService;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ContributionFlowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $member;

    protected Group $group;

    protected ContributionService $contributionService;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        Role::create(['name' => 'treasurer', 'description' => 'Treasurer']);

        $this->member = User::factory()->create();
        $this->member->roles()->attach(Role::where('name', 'member')->first());
        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        $this->group->users()->attach($this->member->id, [
            'status' => 'active',
            'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
        $contributionRepository = new ContributionRepository(new Contribution);
        $this->contributionService = new ContributionService(
            $contributionRepository,
            app(NotificationService::class),
        );
    }

    public function test_member_can_record_contribution(): void
    {
        $contribution = $this->contributionService->recordContribution(
            $this->group->id,
            $this->member->id,
            2500,
            'weekly',
        );
        $this->assertDatabaseHas('contributions', [
            'id' => $contribution->id,
            'user_id' => $this->member->id,
            'amount' => 2500,
            'type' => 'weekly',
            'status' => 'confirmed',
        ]);
        $this->assertDatabaseHas('transactions_ledger', [
            'reference_type' => 'Contribution',
            'reference_id' => $contribution->id,
            'amount' => 2500,
            'direction' => 'IN',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'model_type' => 'Contribution',
            'model_id' => $contribution->id,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->member->id,
            'reference_type' => 'Contribution',
            'reference_id' => $contribution->id,
        ]);
    }

    public function test_ledger_balance_updates_correctly(): void
    {
        $this->contributionService->recordContribution($this->group->id, $this->member->id, 2500, 'weekly');
        $this->contributionService->recordContribution($this->group->id, $this->member->id, 2000, 'social_fund');
        $totalIn = TransactionLedger::where('group_id', $this->group->id)
            ->where('direction', 'IN')->sum('amount');
        $this->assertEquals(4500, $totalIn);
        $this->assertDatabaseCount('transactions_ledger', 2);
    }
}
