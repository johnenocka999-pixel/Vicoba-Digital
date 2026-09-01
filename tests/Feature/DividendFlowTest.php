<?php

namespace Tests\Feature;

use App\Models\Contribution;
use App\Models\Group;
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

class DividendFlowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $member;

    protected Group $group;

    protected LedgerService $ledgerService;

    protected ContributionService $contributionService;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        Role::create(['name' => 'chairperson', 'description' => 'Chairperson']);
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
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
        $ledgerRepository = new LedgerRepository(new TransactionLedger);
        $this->ledgerService = new LedgerService($ledgerRepository);
        $contributionRepository = new ContributionRepository(new Contribution);
        $this->contributionService = new ContributionService($contributionRepository);
    }

    public function test_dividend_calculation(): void
    {
        $this->contributionService->recordContribution($this->group->id, $this->member->id, 10000, 'weekly');
        $balance = $this->ledgerService->getGroupBalance($this->group->id);
        $this->assertEquals(10000, (int) $balance);
        $totalShares = Contribution::where('group_id', $this->group->id)->where('status', 'confirmed')->sum('amount');
        $this->assertEquals(10000, $totalShares);
        $profitShare = $balance * 0.3;
        $this->assertEquals(3000, $profitShare);
    }

    public function test_dividend_distribution(): void
    {
        $this->contributionService->recordContribution($this->group->id, $this->member->id, 20000, 'weekly');
        $balance = $this->ledgerService->getGroupBalance($this->group->id);
        $dividendPool = $balance * 0.3;
        $totalShares = Contribution::where('group_id', $this->group->id)->where('status', 'confirmed')->sum('amount');
        $sharePercent = $totalShares > 0 ? 20000 / $totalShares : 0;
        $memberDividend = round($sharePercent * $dividendPool, 2);
        $this->assertEquals(6000, $dividendPool);
        $this->assertEquals(6000, $memberDividend);
        $this->ledgerService->createEntry(
            $this->group->id, $this->member->id, 'dividend', 'OUT',
            $memberDividend, 'Dividend', $this->group->id,
            "Dividend distribution: {$memberDividend} TSh"
        );
        $this->assertDatabaseHas('transactions_ledger', [
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'type' => 'dividend',
            'direction' => 'OUT',
            'amount' => $memberDividend,
        ]);
    }
}
