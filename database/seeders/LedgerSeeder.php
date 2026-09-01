<?php
namespace Database\Seeders;
use App\Models\TransactionLedger;
use App\Models\Group;
use Illuminate\Database\Seeder;
class LedgerSeeder extends Seeder
{
    public function run(): void
    {
        TransactionLedger::query()->delete();
        $group = Group::first();
        $balance = 0;

        $contributions = \App\Models\Contribution::orderBy('created_at')->get();
        foreach ($contributions as $c) {
            $balance += $c->amount;
            TransactionLedger::create([
                'group_id' => $group->id,
                'user_id' => null,
                'type' => 'contribution',
                'direction' => 'IN',
                'amount' => $c->amount,
                'balance_before' => $balance - $c->amount,
                'balance_after' => $balance,
                'reference_type' => 'Contribution',
                'reference_id' => $c->id,
                'description' => "Michango ya {$c->user->name} ({$c->type})",
                'created_at' => $c->created_at,
            ]);
        }

        $loans = \App\Models\Loan::whereIn('status', ['active', 'completed'])->get();
        foreach ($loans as $loan) {
            $balance -= $loan->amount;
            TransactionLedger::create([
                'group_id' => $group->id,
                'user_id' => null,
                'type' => 'loan_disbursement',
                'direction' => 'OUT',
                'amount' => $loan->amount,
                'balance_before' => $balance + $loan->amount,
                'balance_after' => $balance,
                'reference_type' => 'Loan',
                'reference_id' => $loan->id,
                'description' => "Utoaji wa mkopo kwa {$loan->user->name}",
                'created_at' => $loan->approved_at ?? $loan->created_at,
            ]);
        }

        $repayments = \App\Models\LoanRepayment::orderBy('payment_date')->get();
        foreach ($repayments as $repayment) {
            $balance += $repayment->amount;
            TransactionLedger::create([
                'group_id' => $group->id,
                'user_id' => null,
                'type' => 'loan_repayment',
                'direction' => 'IN',
                'amount' => $repayment->amount,
                'balance_before' => $balance - $repayment->amount,
                'balance_after' => $balance,
                'reference_type' => 'Loan',
                'reference_id' => $repayment->loan_id,
                'description' => "Malipo ya mkopo kutoka {$repayment->loan->user->name}",
                'created_at' => $repayment->payment_date,
            ]);
        }

        $fines = \App\Models\Fine::where('status', 'paid')->whereNotNull('paid_at')->orderBy('paid_at')->get();
        foreach ($fines as $fine) {
            $balance += $fine->amount;
            TransactionLedger::create([
                'group_id' => $group->id,
                'user_id' => null,
                'type' => 'fine',
                'direction' => 'IN',
                'amount' => $fine->amount,
                'balance_before' => $balance - $fine->amount,
                'balance_after' => $balance,
                'reference_type' => 'Fine',
                'reference_id' => $fine->id,
                'description' => "Faini iliyolipwa na {$fine->user->name}",
                'created_at' => $fine->paid_at,
            ]);
        }

        $socialFundDisbursements = \App\Models\SocialFundDisbursement::where('status', 'disbursed')->whereNotNull('disbursed_at')->orderBy('disbursed_at')->get();
        foreach ($socialFundDisbursements as $disbursement) {
            $balance -= $disbursement->amount;
            TransactionLedger::create([
                'group_id' => $group->id,
                'user_id' => null,
                'type' => 'social_fund_disbursement',
                'direction' => 'OUT',
                'amount' => $disbursement->amount,
                'balance_before' => $balance + $disbursement->amount,
                'balance_after' => $balance,
                'reference_type' => 'SocialFundDisbursement',
                'reference_id' => $disbursement->id,
                'description' => "Utoaji wa fedha ya jamii kwa {$disbursement->beneficiary}",
                'created_at' => $disbursement->disbursed_at,
            ]);
        }

        $withdrawals = \App\Models\WithdrawalRequest::where('status', 'approved')->whereNotNull('approved_at')->orderBy('approved_at')->get();
        foreach ($withdrawals as $withdrawal) {
            $balance -= $withdrawal->amount;
            TransactionLedger::create([
                'group_id' => $group->id,
                'user_id' => null,
                'type' => 'withdrawal',
                'direction' => 'OUT',
                'amount' => $withdrawal->amount,
                'balance_before' => $balance + $withdrawal->amount,
                'balance_after' => $balance,
                'reference_type' => 'WithdrawalRequest',
                'reference_id' => $withdrawal->id,
                'description' => "Uondoaji wa fedha na {$withdrawal->user->name}",
                'created_at' => $withdrawal->approved_at,
            ]);
        }
    }
}
