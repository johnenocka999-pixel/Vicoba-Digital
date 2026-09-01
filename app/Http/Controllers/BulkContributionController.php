<?php

namespace App\Http\Controllers;

use App\Models\GroupMember;
use App\Services\ContributionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BulkContributionController extends Controller
{
    public function __construct(
        protected ContributionService $contributionService
    ) {}

    public function create()
    {
        $group = defaultGroup();

        if (! $group) {
            return redirect()->route('contributions.index')->with('error', __('messages.error_no_active_group'));
        }

        $members = GroupMember::where('group_id', $group->id)->where('status', 'active')->with('user')->get();

        return view('contributions.bulk', compact('group', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:weekly,social_fund,penalty',
            'amounts' => 'required|array',
            'amounts.*' => 'numeric|min:0',
            'member_ids' => 'nullable|array',
            'transaction_date' => 'nullable|date',
        ]);

        $groupId = defaultGroupId();
        $checkedIds = array_map('intval', $request->input('member_ids', []));
        $memberIds = GroupMember::where('group_id', $groupId)->where('status', 'active')->pluck('user_id')->toArray();
        $errors = [];
        $validEntries = [];

        foreach ($validated['amounts'] as $userId => $amount) {
            $uid = (int) $userId;

            if (! in_array($uid, $memberIds)) {
                $errors[] = __('messages.error_not_active_member', ['id' => $userId]);

                continue;
            }

            // Only include if checkbox was checked AND amount > 0
            if ($amount > 0 && in_array($uid, $checkedIds)) {
                $validEntries[] = ['user_id' => $userId, 'amount' => $amount];
            }
        }

        if (! empty($errors)) {
            return back()->with('error', implode(' ', $errors))->withInput();
        }

        if (empty($validEntries)) {
            return back()->with('error', __('messages.bulk_no_entries'))->withInput();
        }

        $count = 0;
        DB::transaction(function () use ($validEntries, $validated, $groupId, &$count) {
            foreach ($validEntries as $entry) {
                $this->contributionService->recordContribution(
                    $groupId, $entry['user_id'], $entry['amount'], $validated['type'],
                    'Bulk entry', $validated['transaction_date'] ?? null
                );
                $count++;
            }
        });

        return redirect()->route('contributions.index')->with('success', __('messages.contributions_recorded_bulk', ['count' => $count]));
    }
}
