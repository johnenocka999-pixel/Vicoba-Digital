<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Loan;
use App\Models\Role;
use App\Models\TransactionLedger;
use App\Models\User;
use App\Repositories\LedgerRepository;
use App\Repositories\LoanRepository;
use App\Services\AuditService;
use App\Services\LedgerService;
use App\Services\LoanService;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LoanFlowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $member;

    protected User $chairperson;

    protected Group $group;

    protected LoanService $loanService;

    protected LedgerService $ledgerService;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        Role::create(['name' => 'chairperson', 'description' => 'Chairperson']);

        $this->member = User::factory()->create();
        $this->member->roles()->attach(Role::where('name', 'member')->first());
        $this->chairperson = User::factory()->create();
        $this->chairperson->roles()->attach(Role::where('name', 'chairperson')->first());
        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        $this->group->users()->attach($this->member->id, [
            'status' => 'active', 'joined_at' => now(),
            'activated_at' => now()->subWeeks(8),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
        $this->group->users()->attach($this->chairperson->id, [
            'status' => 'active', 'joined_at' => now(),
            'activated_at' => now()->subWeeks(8),
            'role_id' => Role::where('name', 'chairperson')->first()->id,
        ]);
        $ledgerRepository = new LedgerRepository(new TransactionLedger);
        $this->ledgerService = new LedgerService($ledgerRepository);
        $auditService = new AuditService;
        $notificationService = new NotificationService;
        $this->loanService = new LoanService(
            new LoanRepository(new Loan),
            $this->ledgerService,
            $auditService,
            $notificationService
        );
        // Record contributions so group has balance and member has loan limit
        $this->ledgerService->recordContribution($this->group->id, $this->member->id, 2500, 1);
        $this->ledgerService->recordContribution($this->group->id, $this->member->id, 2500, 2);
        \App\Models\Contribution::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'amount' => 100000,
            'type' => 'weekly',
            'status' => 'confirmed',
            'transaction_date' => now(),
        ]);
    }

    public function test_member_can_apply_for_loan(): void
    {
        $loan = $this->loanService->applyForLoan($this->group->id, $this->member->id, 100000, 'Business expansion');
        $this->assertEquals('pending', $loan->status);
        $this->assertEquals(110000, $loan->total_payable);
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'pending']);
        $this->assertDatabaseHas('audit_logs', ['model_type' => 'Loan', 'model_id' => $loan->id]);
    }

    public function test_chairperson_can_approve_loan(): void
    {
        $loan = $this->loanService->applyForLoan($this->group->id, $this->member->id, 5000, 'Business');
        $approvedLoan = $this->loanService->approveLoan($loan->id, $this->chairperson->id);
        $this->assertEquals('approved', $approvedLoan->status);
        $this->assertDatabaseHas('transactions_ledger', [
            'reference_type' => 'Loan',
            'reference_id' => $loan->id,
            'direction' => 'OUT',
        ]);
    }

    public function test_loan_repayment_updates_balance(): void
    {
        $loan = $this->loanService->applyForLoan($this->group->id, $this->member->id, 4000, 'Business');
        $this->loanService->approveLoan($loan->id, $this->chairperson->id);
        $balanceAfterDisbursement = $this->ledgerService->getGroupBalance($this->group->id);
        $this->assertEquals(1000, (int) $balanceAfterDisbursement);
        $this->loanService->processRepayment($loan->id, 2000);
        $balanceAfterRepayment = $this->ledgerService->getGroupBalance($this->group->id);
        $this->assertEquals(3000, (int) $balanceAfterRepayment);
    }
}
