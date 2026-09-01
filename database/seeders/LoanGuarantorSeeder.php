<?php

namespace Database\Seeders;

use App\Models\Loan;
use App\Models\LoanGuarantor;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanGuarantorSeeder extends Seeder
{
    public function run(): void
    {
        $grace = User::where('email', 'grace@gmail.com')->first();
        $hussein = User::where('email', 'hussein@gmail.com')->first();
        $irene = User::where('email', 'irene@gmail.com')->first();
        $joseph = User::where('email', 'joseph@gmail.com')->first();
        $leah = User::where('email', 'leah@gmail.com')->first();
        $musa = User::where('email', 'musa@gmail.com')->first();
        $naomi = User::where('email', 'naomi@gmail.com')->first();
        $khadija = User::where('email', 'khadija@gmail.com')->first();

        // David's loan - Irene (approved) and Joseph (approved)
        $davidLoan = Loan::where('user_id', User::where('email', 'david@gmail.com')->first()->id)->where('status', 'active')->first();
        if ($davidLoan) {
            LoanGuarantor::updateOrCreate(
                ['loan_id' => $davidLoan->id, 'user_id' => $irene->id],
                [
                    'guaranteed_amount' => 75000,
                    'status' => 'approved',
                    'responded_at' => now()->subMonths(1)->addWeek(1),
                ]
            );
            LoanGuarantor::updateOrCreate(
                ['loan_id' => $davidLoan->id, 'user_id' => $joseph->id],
                [
                    'guaranteed_amount' => 75000,
                    'status' => 'approved',
                    'responded_at' => now()->subMonths(1)->addWeek(2),
                ]
            );
        }

        // Grace's loan - Leah (approved) and Musa (approved)
        $graceLoan = Loan::where('user_id', $grace->id)->where('status', 'active')->first();
        if ($graceLoan) {
            LoanGuarantor::updateOrCreate(
                ['loan_id' => $graceLoan->id, 'user_id' => $leah->id],
                [
                    'guaranteed_amount' => 60000,
                    'status' => 'approved',
                    'responded_at' => now()->subMonths(2)->addWeek(2),
                ]
            );
            LoanGuarantor::updateOrCreate(
                ['loan_id' => $graceLoan->id, 'user_id' => $musa->id],
                [
                    'guaranteed_amount' => 60000,
                    'status' => 'approved',
                    'responded_at' => now()->subMonths(2)->addWeek(3),
                ]
            );
        }

        // Hussein's loan - Naomi (approved) and Khadija (pending)
        $husseinLoan = Loan::where('user_id', $hussein->id)->where('status', 'active')->first();
        if ($husseinLoan) {
            LoanGuarantor::updateOrCreate(
                ['loan_id' => $husseinLoan->id, 'user_id' => $naomi->id],
                [
                    'guaranteed_amount' => 100000,
                    'status' => 'approved',
                    'responded_at' => now()->subMonths(1)->addWeek(3),
                ]
            );
            LoanGuarantor::updateOrCreate(
                ['loan_id' => $husseinLoan->id, 'user_id' => $khadija->id],
                [
                    'guaranteed_amount' => 100000,
                    'status' => 'pending',
                ]
            );
        }
    }
}
