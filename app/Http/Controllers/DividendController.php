<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\GroupMember;
use App\Models\TransactionLedger;
use App\Services\AuditService;
use App\Services\LedgerService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;

class DividendController extends Controller
{
    public function __construct(
        protected LedgerService $ledgerService,
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $groupId = defaultGroupId();
        $balance = $this->ledgerService->getGroupBalance($groupId);
        $availableForDistribution = round($balance * 0.3, 2);

        $totalDistributed = TransactionLedger::where('group_id', $groupId)
            ->where('type', 'dividend')->where('direction', 'OUT')->sum('amount');

        $pendingDistribution = max(0, $availableForDistribution - $totalDistributed);

        $lastDistribution = TransactionLedger::where('group_id', $groupId)
            ->where('type', 'dividend')->where('direction', 'OUT')
            ->latest()->first();

        $lastDistributionDate = $lastDistribution?->created_at?->format('d M Y') ?? '—';

        $distributionHistory = TransactionLedger::where('group_id', $groupId)
            ->where('type', 'dividend')->where('direction', 'OUT')
            ->with('user')->latest()->get();

        $perMember = TransactionLedger::where('group_id', $groupId)
            ->where('type', 'dividend')->where('direction', 'OUT')
            ->selectRaw('user_id, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('user_id')->with('user')->get();

        return view('dividends.index', compact(
            'availableForDistribution', 'totalDistributed',
            'pendingDistribution', 'lastDistributionDate', 'distributionHistory', 'perMember'
        ));
    }

    public function calculate()
    {
        $group = defaultGroup();
        if (! $group) {
            return redirect()->route('dividends.index')->with('error', __('messages.error_no_active_group'));
        }
        $balance = $this->ledgerService->getGroupBalance($group->id);
        $totalShares = Contribution::where('group_id', $group->id)->where('status', 'confirmed')->sum('amount');
        $profitShare = $balance * 0.3;

        $members = GroupMember::where('group_id', $group->id)->where('status', 'active')->with('user')->get();
        $memberShares = [];
        foreach ($members as $member) {
            $saved = Contribution::where('group_id', $group->id)->where('user_id', $member->user_id)->where('status', 'confirmed')->sum('amount');
            $sharePercent = $totalShares > 0 ? $saved / $totalShares : 0;
            $memberShares[] = [
                'user' => $member->user,
                'saved' => $saved,
                'share_percent' => round($sharePercent * 100, 2),
                'dividend' => round($sharePercent * $profitShare, 2),
            ];
        }

        return view('dividends.results', compact('group', 'balance', 'profitShare', 'memberShares'));
    }

    public function distribute()
    {
        $group = defaultGroup();
        if (! $group) {
            return redirect()->route('dividends.index')->with('error', __('messages.error_no_active_group'));
        }
        $balance = $this->ledgerService->getGroupBalance($group->id);
        $totalShares = Contribution::where('group_id', $group->id)->where('status', 'confirmed')->sum('amount');
        $profitShare = $balance * 0.3;
        $members = GroupMember::where('group_id', $group->id)->where('status', 'active')->get();

        DB::transaction(function () use ($group, $members, $totalShares, $profitShare) {
            foreach ($members as $member) {
                $saved = Contribution::where('group_id', $group->id)->where('user_id', $member->user_id)->where('status', 'confirmed')->sum('amount');
                $sharePercent = $totalShares > 0 ? $saved / $totalShares : 0;
                $dividendAmount = round($sharePercent * $profitShare, 2);
                if ($dividendAmount <= 0) {
                    continue;
                }

                $this->ledgerService->createEntry(
                    $group->id, $member->user_id, 'dividend', 'OUT',
                    $dividendAmount, 'Dividend', $group->id,
                    "Dividend distribution: {$dividendAmount} TSh"
                );
                $this->notificationService->notifyUser($member->user_id, __('messages.notif_dividend_received'),
                    __('messages.notif_dividend_received_msg', ['amount' => number_format($dividendAmount), 'group' => $group->name]), 'success');
            }
            $this->auditService->log('CREATE', 'Dividend', $group->id,
                "Dividends distributed for {$group->name}: {$profitShare} TSh");

            $this->notificationService->notifyGroup(
                $group->id,
                __('messages.notif_dividends_distributed'),
                __('messages.notif_dividends_distributed_msg', ['amount' => number_format($profitShare)]),
                'success',
                null,
                null,
                'contribution'
            );
        });

        return redirect()->route('dividends.index')->with('success', __('messages.dividends_distributed'));
    }
}
