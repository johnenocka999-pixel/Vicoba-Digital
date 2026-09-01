<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocialFundController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $groupId = defaultGroupId();
        $dateFrom = $request->input('date_from', now()->startOfYear()->format('Y-m-d'));
        $dateTo = $request->input('date_to', now()->format('Y-m-d'));

        $isPersonal = ! in_array($user->roles->first()?->name, ['treasurer', 'secretary', 'chairperson']);

        $query = Contribution::where('type', 'social_fund')
            ->where('group_id', $groupId)
            ->when($isPersonal, fn ($q) => $q->where('user_id', $user->id))
            ->when($dateFrom, fn ($q) => $q->whereDate('transaction_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('transaction_date', '<=', $dateTo));

        $totalFunds = (clone $query)->where('status', 'confirmed')->sum('amount');
        $thisMonth = (clone $query)->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)->where('status', 'confirmed')->sum('amount');
        $contributorsThisMonth = Contribution::where('type', 'social_fund')
            ->where('group_id', $groupId)
            ->where('status', 'confirmed')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->distinct('user_id')->count('user_id');

        $socialFunds = $query->with('user', 'group')->latest()->paginate(20);

        return view('social-fund.index', compact(
            'socialFunds', 'dateFrom', 'dateTo',
            'totalFunds', 'thisMonth', 'contributorsThisMonth', 'isPersonal'
        ));
    }

    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        $groupId = defaultGroupId();
        $isPersonal = ! in_array($user->roles->first()?->name, ['treasurer', 'secretary', 'chairperson']);
        $query = Contribution::where('type', 'social_fund')
            ->where('group_id', $groupId)
            ->when($isPersonal, fn ($q) => $q->where('user_id', $user->id))
            ->with('user', 'group')->latest();

        $socialFunds = $query->get();
        $csv = "Date,Member,Group,Amount,Status,Notes\n";
        foreach ($socialFunds as $c) {
            $groupName = $c->group->name ?? '';
            $notes = $c->notes ?? '';
            $csv .= "\"{$c->transaction_date->format('d/m/Y')}\",\"{$c->user->name}\",\"{$groupName}\",{$c->amount},{$c->status},\"{$notes}\"\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="social-fund.csv"');
    }
}
