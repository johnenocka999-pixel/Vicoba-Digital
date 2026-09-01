<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>e-Passbook - {{ $user->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; line-height: 1.5; color: #1e293b; margin: 0; padding: 0; }
        .page { padding: 30px 35px; }

        .cover-header { text-align: center; border-bottom: 3px solid #0d6b6e; padding-bottom: 18px; margin-bottom: 22px; }
        .cover-header h1 { font-size: 20px; margin: 0 0 2px 0; color: #0d6b6e; letter-spacing: 1px; text-transform: uppercase; }
        .cover-header .badge { font-size: 9px; color: #fff; background: #0d6b6e; display: inline-block; padding: 3px 14px; border-radius: 12px; margin-top: 4px; letter-spacing: 0.5px; text-transform: uppercase; }
        .cover-header .meta { font-size: 10px; color: #64748b; margin-top: 8px; }
        .cover-header .meta span { display: inline-block; margin: 0 10px; }

        .member-info { margin-bottom: 20px; }
        .member-info table { width: 100%; border-collapse: collapse; }
        .member-info td { padding: 4px 0; font-size: 11px; vertical-align: top; }
        .member-info .label { color: #64748b; width: 130px; font-weight: 600; }

        .section-title { font-size: 13px; font-weight: 700; color: #0d6b6e; border-bottom: 2px solid #0d6b6e; padding-bottom: 4px; margin: 22px 0 10px 0; text-transform: uppercase; letter-spacing: 0.5px; }

        .snapshot { margin-bottom: 20px; }
        .snapshot table { width: 100%; border-collapse: collapse; }
        .snapshot td { padding: 5px 10px; font-size: 11px; border: 1px solid #e2e8f0; }
        .snapshot .label { background: #f8fafc; font-weight: 600; color: #334155; width: 50%; }
        .snapshot .value { text-align: right; font-weight: 700; color: #1e293b; }
        .snapshot .value.positive { color: #059669; }
        .snapshot .value.negative { color: #dc2626; }
        .snapshot tr:last-child td { border-bottom: 2px solid #0d6b6e; }

        table.transactions { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.transactions th { background: #0d6b6e; color: #fff; font-size: 10px; font-weight: 700; padding: 6px 8px; text-align: left; text-transform: uppercase; letter-spacing: 0.3px; }
        table.transactions td { padding: 5px 8px; font-size: 10px; border-bottom: 1px solid #e2e8f0; }
        table.transactions tr:nth-child(even) td { background: #f8fafc; }
        table.transactions .tx-date { color: #64748b; white-space: nowrap; }
        table.transactions .tx-desc { font-weight: 500; }
        table.transactions .tx-credit { color: #059669; text-align: right; font-weight: 600; }
        table.transactions .tx-debit { color: #dc2626; text-align: right; font-weight: 600; }
        table.transactions .tx-type { text-align: center; }
        table.transactions .tx-balance { text-align: right; font-weight: 700; }
        .type-badge { display: inline-block; padding: 1px 7px; border-radius: 8px; font-size: 8px; font-weight: 600; }
        .type-badge.contribution { background: #d1fae5; color: #065f46; }
        .type-badge.loan { background: #fef3c7; color: #92400e; }
        .type-badge.repayment { background: #dbeafe; color: #1e40af; }
        .type-badge.fine { background: #fee2e2; color: #991b1b; }
        .status-pill { font-size: 8px; padding: 1px 6px; border-radius: 8px; font-weight: 600; }
        .status-pill.confirmed { background: #d1fae5; color: #065f46; }
        .status-pill.pending { background: #fef3c7; color: #92400e; }
        .status-pill.completed { background: #d1fae5; color: #065f46; }
        .status-pill.active { background: #dbeafe; color: #1e40af; }
        .status-pill.approved { background: #dbeafe; color: #1e40af; }
        .status-pill.disbursed { background: #dbeafe; color: #1e40af; }
        .status-pill.paid { background: #d1fae5; color: #065f46; }

        .savings-section { margin-top: 22px; }
        .savings-section table { width: 100%; border-collapse: collapse; }
        .savings-section th { background: #f1f5f9; font-size: 10px; font-weight: 700; padding: 5px 8px; text-align: left; color: #334155; border: 1px solid #e2e8f0; }
        .savings-section td { padding: 4px 8px; font-size: 10px; border: 1px solid #e2e8f0; }
        .savings-section .progress-bar { background: #e2e8f0; border-radius: 6px; height: 10px; width: 100%; overflow: hidden; }
        .savings-section .progress-fill { background: #0d6b6e; height: 10px; border-radius: 6px; }

        .footer { margin-top: 30px; text-align: center; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .footer .page-number { color: #64748b; }
    </style>
</head>
<body>
    <div class="page">
        <div class="cover-header">
            <h1>Member e-Passbook</h1>
            <div class="badge">{{ $group?->name ?? 'Vikoba Group' }}</div>
            <div class="meta">
                <span>{{ $user->name }}</span>
                &middot;
                <span>{{ now()->format('d F Y') }}</span>
            </div>
        </div>

        <div class="member-info">
            <table>
                <tr><td class="label">Member Name</td><td>{{ $user->name }}</td></tr>
                <tr><td class="label">Email</td><td>{{ $user->email }}</td></tr>
                <tr><td class="label">Phone</td><td>{{ $user->phone ?? '—' }}</td></tr>
                <tr><td class="label">Group</td><td>{{ $group?->name ?? '—' }}</td></tr>
                <tr><td class="label">Statement Date</td><td>{{ now()->format('d F Y H:i') }}</td></tr>
            </table>
        </div>

        <h2 class="section-title">Financial Snapshot</h2>
        <div class="snapshot">
            <table>
                <tr><td class="label">Total Savings (Weekly)</td><td class="value positive">{{ number_format($weeklyContributions) }} TSh</td></tr>
                <tr><td class="label">Total Contributions</td><td class="value positive">{{ number_format($totalContributions) }} TSh</td></tr>
                <tr><td class="label">Social Fund Contributions</td><td class="value positive">{{ number_format($socialFundTotal) }} TSh</td></tr>
                <tr><td class="label">Total Loan Disbursed</td><td class="value negative">{{ number_format($totalLoanDisbursed) }} TSh</td></tr>
                <tr><td class="label">Active Loan Balance</td><td class="value negative">{{ number_format($activeLoanBalance) }} TSh</td></tr>
                <tr><td class="label">Total Repaid</td><td class="value positive">{{ number_format($totalRepaid) }} TSh</td></tr>
                <tr><td class="label">Unpaid Fines</td><td class="value negative">{{ number_format($unpaidFines) }} TSh</td></tr>
            </table>
        </div>

        <h2 class="section-title">Transaction History</h2>
        <table class="transactions">
            <thead>
                <tr>
                    <th style="width:70px">Date</th>
                    <th>Description</th>
                    <th style="width:70px">Type</th>
                    <th style="width:70px">Amount</th>
                    <th style="width:70px">Balance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                <tr>
                    <td class="tx-date">{{ $tx['date'] instanceof \Carbon\Carbon ? $tx['date']->format('d M Y') : $tx['date'] }}</td>
                    <td class="tx-desc">{{ $tx['description'] }}</td>
                    <td class="tx-type">
                        <span class="type-badge {{ strtolower($tx['type']) }}">
                            {{ $tx['type'] === 'Contribution' ? 'DEP' : ($tx['type'] === 'Loan' ? 'LON' : ($tx['type'] === 'Repayment' ? 'REP' : 'FIN')) }}
                        </span>
                    </td>
                    <td class="{{ in_array($tx['type'], ['Contribution', 'Repayment']) ? 'tx-credit' : 'tx-debit' }}">
                        {{ in_array($tx['type'], ['Contribution', 'Repayment']) ? '+' : '-' }}{{ number_format($tx['amount']) }}
                    </td>
                    <td class="tx-balance">{{ number_format($tx['balance']) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:20px;">No transactions recorded</td></tr>
                @endforelse
            </tbody>
        </table>

        @if($savingsGoals->count() > 0)
        <h2 class="section-title">Savings Goals</h2>
        <div class="savings-section">
            <table>
                <thead>
                    <tr>
                        <th>Goal</th>
                        <th>Target</th>
                        <th>Saved</th>
                        <th>Progress</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($savingsGoals as $goal)
                    <tr>
                        <td>{{ $goal->name }}</td>
                        <td>{{ number_format($goal->target_amount) }}</td>
                        <td>{{ number_format($goal->current_amount) }}</td>
                        <td>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width:{{ min(100, $goal->progress()) }}%"></div>
                            </div>
                            <span style="font-size:9px;">{{ $goal->progress() }}%</span>
                        </td>
                        <td><span class="status-pill {{ $goal->status }}">{{ ucfirst($goal->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <div class="footer">
            <span>Generated on {{ now()->format('d F Y H:i') }}</span>
            &middot;
            <span class="page-number">Page {PAGE_NUM} of {PAGE_COUNT}</span>
            &middot;
            <span>Member e-Passbook — {{ $user->name }}</span>
        </div>
    </div>
</body>
</html>