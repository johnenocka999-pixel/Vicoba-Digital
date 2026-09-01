<?php

namespace Tests\Feature;

use App\Models\Contribution;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Loan;
use App\Models\Role;
use App\Models\User;
use App\Repositories\LoanRepository;
use App\Services\AuditService;
use App\Services\LedgerService;
use App\Services\LoanService;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanAmortizationTest extends TestCase
{
    use RefreshDatabase;

    protected User $chairperson;

    protected User $member;

    protected Group $group;

    protected LoanService $loanService;

    protected LedgerService $ledgerService;

    protected function setUp(): void
    {
        parent::setUp();
        Role::insert([

            ['name' => 'chairperson', 'description' => 'Chairperson'],
            ['name' => 'member', 'description' => 'Member'],
        ]);
        $this->chairperson = User::factory()->create(['is_active' => true]);
        $this->chairperson->roles()->attach(Role::where('name', 'chairperson')->first());
        $this->member = User::factory()->create(['is_active' => true]);
        $this->member->roles()->attach(Role::where('name', 'member')->first());
        $this->group = Group::create([
            'name' => 'Test Group', 'description' => 'Test',
            'contribution_minimum' => 1000, 'social_fund_amount' => 500, 'interest_rate' => 10, 'status' => 'active',
        ]);
        foreach ([$this->chairperson, $this->member] as $u) {
            GroupMember::create([
                'user_id' => $u->id, 'group_id' => $this->group->id,
                'status' => 'active', 'role_id' => Role::where('name', $u->id === $this->chairperson->id ? 'chairperson' : 'member')->first()->id, 'joined_at' => now(), 'activated_at' => now()->subWeeks(8),
            ]);
        }
        $this->ledgerService = $this->app->make(LedgerService::class);
        // Seed group balance so loan disbursement can work
        $contribution = Contribution::create([
            'group_id' => $this->group->id, 'user_id' => $this->member->id,
            'amount' => 500000, 'type' => 'weekly', 'status' => 'confirmed',
            'transaction_date' => now(),
        ]);
        $this->ledgerService->recordContribution($this->group->id, $this->member->id, 500000, $contribution->id);
        $this->loanService = new LoanService(
            new LoanRepository(new Loan),
            $this->ledgerService,
            $this->app->make(AuditService::class),
            $this->app->make(NotificationService::class),
        );
    }

    public function test_approve_loan_generates_amortization_schedule(): void
    {
        $loan = $this->loanService->applyForLoan($this->group->id, $this->member->id, 100000, 'Test', 10, 4);
        $this->assertEquals(4, $loan->duration_weeks);
        $this->assertEquals(110000, $loan->total_payable);

        $approved = $this->loanService->approveLoan($loan->id, $this->chairperson->id);
        $this->assertEquals('approved', $approved->status);

        $schedules = $approved->schedules;
        $this->assertCount(4, $schedules);

        $expectedInstallment = 27500.00;
        foreach ($schedules as $i => $schedule) {
            $this->assertEquals($i + 1, $schedule->installment_number);
            $this->assertEquals($expectedInstallment, $schedule->amount);
            $this->assertEquals(25000.00, $schedule->principal);
            $this->assertEquals(2500.00, $schedule->interest);
            $this->assertEquals('pending', $schedule->status);
            $this->assertEquals(0, $schedule->paid_amount);
            $this->assertNotNull($schedule->due_date);
        }
    }

    public function test_amortization_schedule_updates_on_repayment(): void
    {
        $loan = $this->loanService->applyForLoan($this->group->id, $this->member->id, 100000, 'Test', 10, 4);
        $this->loanService->approveLoan($loan->id, $this->chairperson->id);

        $loan->refresh();
        $this->loanService->processRepayment($loan->id, 27500);

        $loan->refresh();
        $schedule = $loan->schedules()->where('installment_number', 1)->first();
        $this->assertEquals('paid', $schedule->status);
        $this->assertEquals(27500.00, $schedule->paid_amount);
    }

    public function test_loan_with_custom_duration(): void
    {
        $loan = $this->loanService->applyForLoan($this->group->id, $this->member->id, 50000, 'Test', 10, 8);
        $this->assertEquals(8, $loan->duration_weeks);
        $this->assertEquals(55000, $loan->total_payable);

        $approved = $this->loanService->approveLoan($loan->id, $this->chairperson->id);
        $this->assertCount(8, $approved->schedules);
    }
}
