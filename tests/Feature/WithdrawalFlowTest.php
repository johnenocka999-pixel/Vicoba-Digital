<?php

namespace Tests\Feature;

use App\Models\Contribution;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Loan;
use App\Models\Role;
use App\Models\TransactionLedger;
use App\Models\User;
use App\Repositories\ContributionRepository;
use App\Repositories\LedgerRepository;
use App\Services\ContributionService;
use App\Services\LedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class WithdrawalFlowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $member;

    protected Group $group;

    protected LedgerService $ledgerService;

    protected ContributionService $contributionService;

    protected GroupMember $membership;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);

        $this->member = User::factory()->create();
        $this->member->roles()->attach(Role::where('name', 'member')->first());
        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        $this->membership = GroupMember::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'status' => 'active',
            'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
        $ledgerRepository = new LedgerRepository(new TransactionLedger);
        $this->ledgerService = new LedgerService($ledgerRepository);
        $contributionRepository = new ContributionRepository(new Contribution);
        $this->contributionService = new ContributionService($contributionRepository);
    }

    public function test_withdrawal_calculates_net_payable(): void
    {
        $this->contributionService->recordContribution($this->group->id, $this->member->id, 10000, 'weekly');
        $savings = Contribution::where('group_id', $this->group->id)->where('user_id', $this->member->id)->where('status', 'confirmed')->sum('amount');
        $loans = Loan::where('group_id', $this->group->id)->where('user_id', $this->member->id)->whereIn('status', ['active', 'approved'])->sum('total_payable');
        $netPayable = $savings - $loans;
        $this->assertEquals(10000, $netPayable);
    }

    public function test_withdrawal_with_no_loans(): void
    {
        $this->contributionService->recordContribution($this->group->id, $this->member->id, 15000, 'weekly');
        $this->ledgerService->recordWithdrawal($this->group->id, $this->member->id, 15000, $this->membership->id);
        $this->membership->update(['status' => 'inactive']);
        $this->assertDatabaseHas('transactions_ledger', [
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'type' => 'withdrawal',
            'direction' => 'OUT',
            'amount' => 15000,
        ]);
        $this->assertDatabaseHas('group_members', [
            'id' => $this->membership->id,
            'status' => 'inactive',
        ]);
    }

    public function test_withdrawal_deducts_loan_balance(): void
    {
        $this->contributionService->recordContribution($this->group->id, $this->member->id, 50000, 'weekly');
        $savings = Contribution::where('group_id', $this->group->id)->where('user_id', $this->member->id)->where('status', 'confirmed')->sum('amount');
        $loan = Loan::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 20000,
            'total_payable' => 22000,
            'interest_rate' => 10,
            'status' => 'active',
            'purpose' => 'Test loan',
        ]);
        $loans = Loan::where('group_id', $this->group->id)->where('user_id', $this->member->id)->whereIn('status', ['active', 'approved'])->sum('total_payable');
        $netPayable = $savings - $loans;
        $this->assertEquals(28000, $netPayable);
    }
}
