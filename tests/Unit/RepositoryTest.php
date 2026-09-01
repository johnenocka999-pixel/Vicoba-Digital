<?php

namespace Tests\Unit;

use App\Models\Contribution;
use App\Models\Group;
use App\Models\Loan;
use App\Models\Role;
use App\Models\TransactionLedger;
use App\Models\User;
use App\Repositories\ContributionRepository;
use App\Repositories\LedgerRepository;
use App\Repositories\LoanRepository;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Group $group;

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
    }

    public function test_contribution_repository_create_and_find(): void
    {
        $repo = new ContributionRepository(new Contribution);
        $contribution = $repo->create([
            'group_id' => $this->group->id,
            'user_id' => $this->user->id,
            'amount' => 2500,
            'type' => 'weekly',
            'status' => 'confirmed',
            'transaction_date' => now(),
        ]);
        $this->assertNotNull($contribution->id);
        $found = $repo->findById($contribution->id);
        $this->assertEquals(2500, (int) $found->amount);
    }

    public function test_contribution_repository_get_by_group(): void
    {
        $repo = new ContributionRepository(new Contribution);
        $repo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'amount' => 1000, 'type' => 'weekly', 'status' => 'confirmed', 'transaction_date' => now()]);
        $repo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'amount' => 2000, 'type' => 'social_fund', 'status' => 'confirmed', 'transaction_date' => now()]);
        $contributions = $repo->getByGroup($this->group->id);
        $this->assertCount(2, $contributions);
    }

    public function test_contribution_repository_total_by_group(): void
    {
        $repo = new ContributionRepository(new Contribution);
        $repo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'amount' => 3000, 'type' => 'weekly', 'status' => 'confirmed', 'transaction_date' => now()]);
        $repo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'amount' => 1500, 'type' => 'weekly', 'status' => 'confirmed', 'transaction_date' => now()]);
        $this->assertEquals(4500, $repo->getTotalByGroup($this->group->id));
    }

    public function test_loan_repository_create_and_pending(): void
    {
        $repo = new LoanRepository(new Loan);
        $repo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'amount' => 50000, 'total_payable' => 55000, 'interest_rate' => 10, 'purpose' => 'Business', 'status' => 'pending']);
        $pending = $repo->getPendingApprovals($this->group->id);
        $this->assertCount(1, $pending);
    }

    public function test_loan_repository_active_loans(): void
    {
        $repo = new LoanRepository(new Loan);
        $repo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'amount' => 20000, 'total_payable' => 22000, 'interest_rate' => 10, 'purpose' => 'School', 'status' => 'active']);
        $repo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'amount' => 30000, 'total_payable' => 33000, 'interest_rate' => 10, 'purpose' => 'Farm', 'status' => 'pending']);
        $active = $repo->getActiveLoans($this->group->id);
        $this->assertCount(1, $active);
        $this->assertEquals('School', $active->first()->purpose);
    }

    public function test_ledger_repository_group_balance(): void
    {
        $ledgerRepo = new LedgerRepository(new TransactionLedger);
        $ledgerRepo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'type' => 'contribution', 'direction' => 'IN', 'amount' => 10000, 'balance_before' => 0, 'balance_after' => 10000, 'reference_type' => 'Contribution', 'reference_id' => 1, 'description' => 'Test']);
        $this->assertEquals(10000, (int) $ledgerRepo->getGroupBalance($this->group->id));
    }

    public function test_ledger_repository_get_transactions_by_type(): void
    {
        $ledgerRepo = new LedgerRepository(new TransactionLedger);
        $ledgerRepo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'type' => 'contribution', 'direction' => 'IN', 'amount' => 5000, 'balance_before' => 0, 'balance_after' => 5000, 'reference_type' => 'Contribution', 'reference_id' => 1, 'description' => 'C1']);
        $ledgerRepo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'type' => 'contribution', 'direction' => 'IN', 'amount' => 3000, 'balance_before' => 5000, 'balance_after' => 8000, 'reference_type' => 'Contribution', 'reference_id' => 2, 'description' => 'C2']);
        $ledgerRepo->create(['group_id' => $this->group->id, 'user_id' => $this->user->id, 'type' => 'fine', 'direction' => 'IN', 'amount' => 1000, 'balance_before' => 8000, 'balance_after' => 9000, 'reference_type' => 'Fine', 'reference_id' => 1, 'description' => 'F1']);
        $contributions = $ledgerRepo->getTransactionsByType($this->group->id, 'contribution');
        $this->assertCount(2, $contributions);
        $fines = $ledgerRepo->getTransactionsByType($this->group->id, 'fine');
        $this->assertCount(1, $fines);
    }

    public function test_user_repository(): void
    {
        $repo = new UserRepository(new User);
        $user = $repo->create(['name' => 'Test User', 'email' => 'test@example.com', 'password' => bcrypt('password')]);
        $this->assertNotNull($user->id);
        $found = $repo->findByEmail('test@example.com');
        $this->assertNotNull($found);
        $this->assertEquals('Test User', $found->name);
    }
}
