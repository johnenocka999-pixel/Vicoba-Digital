<?php

namespace Tests\Feature;

use App\Models\Fine;
use App\Models\Group;
use App\Models\Role;
use App\Models\TransactionLedger;
use App\Models\User;
use App\Repositories\LedgerRepository;
use App\Services\LedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class FineFlowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $member;

    protected User $treasurer;

    protected Group $group;

    protected LedgerService $ledgerService;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        Role::create(['name' => 'treasurer', 'description' => 'Treasurer']);

        $this->member = User::factory()->create();
        $this->member->roles()->attach(Role::where('name', 'member')->first());
        $this->treasurer = User::factory()->create();
        $this->treasurer->roles()->attach(Role::where('name', 'treasurer')->first());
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
        $this->group->users()->attach($this->treasurer->id, [
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'treasurer')->first()->id,
        ]);
        $ledgerRepository = new LedgerRepository(new TransactionLedger);
        $this->ledgerService = new LedgerService($ledgerRepository);
    }

    public function test_create_fine_and_check_ledger(): void
    {
        $fine = Fine::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'type' => 'late_contribution',
            'amount' => 2000,
            'status' => 'pending',
            'reason' => 'Late contribution',
        ]);
        $this->ledgerService->recordFine($this->group->id, $this->member->id, 2000, $fine->id);
        $this->assertDatabaseHas('fines', ['id' => $fine->id, 'status' => 'pending', 'amount' => 2000]);
        $this->assertDatabaseHas('transactions_ledger', [
            'reference_type' => 'Fine',
            'reference_id' => $fine->id,
            'amount' => 2000,
            'direction' => 'IN',
        ]);
    }

    public function test_mark_fine_as_paid(): void
    {
        $fine = Fine::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'type' => 'missed_meeting',
            'amount' => 1000,
            'status' => 'pending',
        ]);
        $fine->update(['status' => 'paid', 'paid_at' => now()]);
        $this->assertDatabaseHas('fines', ['id' => $fine->id, 'status' => 'paid']);
        $this->assertNotNull($fine->fresh()->paid_at);
    }

    public function test_group_balance_includes_fines(): void
    {
        $this->ledgerService->recordContribution($this->group->id, $this->member->id, 5000, 1);
        $fine = Fine::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'type' => 'late_loan',
            'amount' => 3000,
            'status' => 'paid',
        ]);
        $this->ledgerService->recordFine($this->group->id, $this->member->id, 3000, $fine->id);
        $balance = $this->ledgerService->getGroupBalance($this->group->id);
        $this->assertEquals(8000, (int) $balance);
    }
}
