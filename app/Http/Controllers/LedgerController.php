<?php

namespace App\Http\Controllers;

use App\Models\TransactionLedger;
use App\Services\LedgerService;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    public function __construct(
        protected LedgerService $ledgerService
    ) {}

    public function index(Request $request)
    {
        $groupId = defaultGroupId();
        $query = TransactionLedger::with('user');
        if ($groupId) {
            $query->where('group_id', $groupId);
        }
        if ($type = $request->type) {
            $query->where('type', $type);
        }
        if ($dir = $request->direction) {
            $query->where('direction', $dir);
        }
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        $transactions = $query->orderBy('id', 'desc')->paginate(15);
        $balance = $groupId ? $this->ledgerService->getGroupBalance($groupId) : 0;

        $kpiQuery = TransactionLedger::where('group_id', $groupId);
        $totalIn = (clone $kpiQuery)->where('direction', 'IN')->sum('amount');
        $totalOut = (clone $kpiQuery)->where('direction', 'OUT')->sum('amount');
        $txnCount = (clone $kpiQuery)->count();

        return view('ledger.index', compact('transactions', 'balance', 'totalIn', 'totalOut', 'txnCount'));
    }

    public function exportCsv(Request $request)
    {
        $query = TransactionLedger::with('user')->where('group_id', defaultGroupId());
        if ($type = $request->type) {
            $query->where('type', $type);
        }
        if ($dir = $request->direction) {
            $query->where('direction', $dir);
        }
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        $transactions = $query->orderBy('id', 'desc')->get();
        $csv = "Date,Type,Description,Amount,Direction,Balance\n";
        foreach ($transactions as $t) {
            $csv .= "{$t->created_at->format('d M H:i')},\"{$this->sanitizeCsv($t->type)}\",\"{$this->sanitizeCsv($t->description)}\",{$t->amount},{$t->direction},{$t->balance_after}\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="ledger.csv"');
    }

    private function sanitizeCsv(string $value): string
    {
        $value = str_replace('"', '""', $value);
        if (in_array(substr($value, 0, 1), ['=', '+', '-', '@', "\t", "\r"])) {
            $value = "\t".$value;
        }

        return $value;
    }
}
