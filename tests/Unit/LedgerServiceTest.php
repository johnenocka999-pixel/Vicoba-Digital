<?php

namespace Tests\Unit;

use App\Models\Group;
use App\Models\Role;
use App\Models\TransactionLedger;
use App\Models\User;
use App\Repositories\LedgerRepository;
use App\Services\LedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LedgerServiceTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Group $group;

    protected LedgerService $ledgerService;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        $this->user = User::factory()->create();
        $this->user->roles()->attach(Role::where('name', 'member')->first());
        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        $ledgerRepository = new LedgerRepository(new TransactionLedger);
        $this->ledgerService = new LedgerService($ledgerRepository);
    }

    public function test_record_contribution_creates_entry(): void
    {
        $entry = $this->ledgerService->recordContribution($this->group->id, $this->user->id, 5000, 1);
        $this->assertEquals('contribution', $entry->type);
        $this->assertEquals('IN', $entry->direction);
        $this->assertEquals(5000, (int) $entry->amount);
        $this->assertNotNull($entry->balance_after);
    }

    public function test_balance_accumulates(): void
    {
        $this->ledgerService->recordContribution($this->group->id, $this->user->id, 3000, 1);
        $this->assertEquals(3000, (int) $this->ledgerService->getGroupBalance($this->group->id));
        $this->ledgerService->recordContribution($this->group->id, $this->user->id, 2000, 2);
        $this->assertEquals(5000, (int) $this->ledgerService->getGroupBalance($this->group->id));
    }

    public function test_loan_disbursement_deducts_balance(): void
    {
        $this->ledgerService->recordContribution($this->group->id, $this->user->id, 10000, 1);
        $this->ledgerService->recordLoanDisbursement($this->group->id, $this->user->id, 4000, 1);
        $this->assertEquals(6000, (int) $this->ledgerService->getGroupBalance($this->group->id));
    }

    public function test_repayment_increases_balance(): void
    {
        $this->ledgerService->recordContribution($this->group->id, $this->user->id, 10000, 1);
        $this->ledgerService->recordLoanDisbursement($this->group->id, $this->user->id, 4000, 1);
        $this->ledgerService->recordRepayment($this->group->id, $this->user->id, 2000, 1);
        $this->assertEquals(8000, (int) $this->ledgerService->getGroupBalance($this->group->id));
    }

    public function test_fine_increases_balance(): void
    {
        $this->ledgerService->recordContribution($this->group->id, $this->user->id, 5000, 1);
        $this->ledgerService->recordFine($this->group->id, $this->user->id, 1000, 1);
        $this->assertEquals(6000, (int) $this->ledgerService->getGroupBalance($this->group->id));
    }

    public function test_withdrawal_deducts_balance(): void
    {
        $this->ledgerService->recordContribution($this->group->id, $this->user->id, 15000, 1);
        $this->ledgerService->recordWithdrawal($this->group->id, $this->user->id, 15000, 1);
        $this->assertEquals(0, (int) $this->ledgerService->getGroupBalance($this->group->id));
    }

    public function test_dividend_deducts_balance(): void
    {
        $this->ledgerService->recordContribution($this->group->id, $this->user->id, 10000, 1);
        $this->ledgerService->recordDividend($this->group->id, $this->user->id, 3000, 1);
        $this->assertEquals(7000, (int) $this->ledgerService->getGroupBalance($this->group->id));
    }

    public function test_multiple_groups_independent_balances(): void
    {
        $group2 = Group::create(['name' => 'Group B', 'contribution_minimum' => 1000, 'social_fund_amount' => 500, 'interest_rate' => 10, 'status' => 'active']);
        $this->ledgerService->recordContribution($this->group->id, $this->user->id, 5000, 1);
        $this->ledgerService->recordContribution($group2->id, $this->user->id, 3000, 1);
        $this->assertEquals(5000, (int) $this->ledgerService->getGroupBalance($this->group->id));
        $this->assertEquals(3000, (int) $this->ledgerService->getGroupBalance($group2->id));
    }
}
