<?php
namespace Database\Seeders;
use App\Models\Loan;
use App\Models\LoanAmortization;
use App\Models\LoanRepayment;
use App\Models\User;
use App\Models\Group;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        LoanAmortization::query()->delete();
        LoanRepayment::query()->delete();
        Loan::query()->delete();
        $group = Group::first();
        $chairperson = User::where('email', 'rehema@gmail.com')->first();

        // Loan 1: Completed loan - Neema (small business)
        $neema = User::where('email', 'neema@gmail.com')->first();
        $loan1 = Loan::create([
            'group_id' => $group->id,
            'user_id' => $neema->id,
            'amount' => 100000,
            'interest_rate' => 10,
            'total_payable' => 110000,
            'duration_weeks' => 4,
            'purpose' => 'Small business expansion - selling vegetables at Kariakoo market',
            'status' => 'completed',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subWeeks(18),
            'disbursed_by' => $chairperson->id,
            'disbursed_at' => now()->subWeeks(17),
        ]);
        $loan1->repayments()->createMany([
            ['amount' => 28000, 'payment_date' => now()->subWeeks(15), 'recorded_by' => $chairperson->id],
            ['amount' => 28000, 'payment_date' => now()->subWeeks(13), 'recorded_by' => $chairperson->id],
            ['amount' => 28000, 'payment_date' => now()->subWeeks(11), 'recorded_by' => $chairperson->id],
            ['amount' => 26000, 'payment_date' => now()->subWeeks(9), 'recorded_by' => $chairperson->id],
        ]);
        $this->createAmortizationSchedules($loan1, now()->subWeeks(18));

        // Loan 2: Completed loan - Baraka (school fees)
        $baraka = User::where('email', 'baraka@gmail.com')->first();
        $loan2 = Loan::create([
            'group_id' => $group->id,
            'user_id' => $baraka->id,
            'amount' => 80000,
            'interest_rate' => 10,
            'total_payable' => 88000,
            'duration_weeks' => 4,
            'purpose' => 'School fees for secondary school - second term',
            'status' => 'completed',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subWeeks(12),
            'disbursed_by' => $chairperson->id,
            'disbursed_at' => now()->subWeeks(11),
        ]);
        $loan2->repayments()->createMany([
            ['amount' => 22000, 'payment_date' => now()->subWeeks(9), 'recorded_by' => $chairperson->id],
            ['amount' => 22000, 'payment_date' => now()->subWeeks(7), 'recorded_by' => $chairperson->id],
            ['amount' => 22000, 'payment_date' => now()->subWeeks(5), 'recorded_by' => $chairperson->id],
            ['amount' => 22000, 'payment_date' => now()->subWeeks(3), 'recorded_by' => $chairperson->id],
        ]);
        $this->createAmortizationSchedules($loan2, now()->subWeeks(12));

        // Loan 3: Active loan - David (medical)
        $david = User::where('email', 'david@gmail.com')->first();
        $loan3 = Loan::create([
            'group_id' => $group->id,
            'user_id' => $david->id,
            'amount' => 150000,
            'interest_rate' => 10,
            'total_payable' => 165000,
            'duration_weeks' => 6,
            'purpose' => 'Emergency medical expenses - family member hospitalized',
            'status' => 'active',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subWeeks(5),
            'disbursed_by' => $chairperson->id,
            'disbursed_at' => now()->subWeeks(4),
        ]);
        $loan3->repayments()->createMany([
            ['amount' => 27500, 'payment_date' => now()->subWeeks(3), 'recorded_by' => $chairperson->id],
            ['amount' => 27500, 'payment_date' => now()->subWeeks(1), 'recorded_by' => $chairperson->id],
        ]);
        $this->createAmortizationSchedules($loan3, now()->subWeeks(5));

        // Loan 4: Active loan - Grace (home improvement, mostly repaid)
        $grace = User::where('email', 'grace@gmail.com')->first();
        $loan4 = Loan::create([
            'group_id' => $group->id,
            'user_id' => $grace->id,
            'amount' => 120000,
            'interest_rate' => 10,
            'total_payable' => 132000,
            'duration_weeks' => 4,
            'purpose' => 'Home roof repair - rain season preparation',
            'status' => 'active',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subWeeks(8),
            'disbursed_by' => $chairperson->id,
            'disbursed_at' => now()->subWeeks(7),
        ]);
        $loan4->repayments()->createMany([
            ['amount' => 33000, 'payment_date' => now()->subWeeks(5), 'recorded_by' => $chairperson->id],
            ['amount' => 33000, 'payment_date' => now()->subWeeks(3), 'recorded_by' => $chairperson->id],
            ['amount' => 33000, 'payment_date' => now()->subWeeks(1), 'recorded_by' => $chairperson->id],
        ]);
        $this->createAmortizationSchedules($loan4, now()->subWeeks(8));

        // Loan 5: Active loan - Hussein (business equipment, has overdue installments)
        $hussein = User::where('email', 'hussein@gmail.com')->first();
        $loan5 = Loan::create([
            'group_id' => $group->id,
            'user_id' => $hussein->id,
            'amount' => 200000,
            'interest_rate' => 10,
            'total_payable' => 220000,
            'duration_weeks' => 6,
            'purpose' => 'Purchase second-hand sewing machine for tailoring shop',
            'status' => 'active',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subWeeks(4),
            'disbursed_by' => $chairperson->id,
            'disbursed_at' => now()->subWeeks(3),
        ]);
        $loan5->repayments()->createMany([
            ['amount' => 36000, 'payment_date' => now()->subWeeks(2), 'recorded_by' => $chairperson->id],
        ]);
        $this->createAmortizationSchedules($loan5, now()->subWeeks(4));

        // Loan 6: Pending loan - Amina (tailoring)
        $amina = User::where('email', 'amina@gmail.com')->first();
        Loan::create([
            'group_id' => $group->id,
            'user_id' => $amina->id,
            'amount' => 150000,
            'interest_rate' => 10,
            'total_payable' => 165000,
            'duration_weeks' => 4,
            'purpose' => 'Tailoring machine purchase and fabric inventory',
            'status' => 'pending',
        ]);

        // Loan 7: Pending loan - Oscar (livestock)
        $oscar = User::where('email', 'oscar@gmail.com')->first();
        Loan::create([
            'group_id' => $group->id,
            'user_id' => $oscar->id,
            'amount' => 180000,
            'interest_rate' => 10,
            'total_payable' => 198000,
            'duration_weeks' => 6,
            'purpose' => 'Purchase dairy cow for milk production business',
            'status' => 'pending',
        ]);

        // Loan 8: Rejected loan - Musa (already has outstanding balance)
        $musa = User::where('email', 'musa@gmail.com')->first();
        Loan::create([
            'group_id' => $group->id,
            'user_id' => $musa->id,
            'amount' => 250000,
            'interest_rate' => 10,
            'total_payable' => 275000,
            'duration_weeks' => 8,
            'purpose' => 'Motorcycle purchase for boda-boda business',
            'status' => 'rejected',
            'notes' => 'Rejected: Exceeds maximum single loan limit for new applicants. Consider applying for a smaller amount.',
        ]);
    }

    protected function createAmortizationSchedules(Loan $loan, $approvedAt): void
    {
        $installmentAmount = round($loan->total_payable / $loan->duration_weeks, 2);
        $principalPerInstallment = round($loan->amount / $loan->duration_weeks, 2);
        $interestPerInstallment = round(($loan->total_payable - $loan->amount) / $loan->duration_weeks, 2);
        $totalPaid = $loan->repayments->sum('amount');

        for ($i = 1; $i <= $loan->duration_weeks; $i++) {
            $dueDate = $approvedAt->copy()->addWeeks($i);
            $schedule = $loan->schedules()->create([
                'installment_number' => $i,
                'amount' => $installmentAmount,
                'principal' => $principalPerInstallment,
                'interest' => $interestPerInstallment,
                'paid_amount' => 0,
                'due_date' => $dueDate,
                'status' => 'pending',
            ]);

            if ($totalPaid > 0) {
                $paidForThis = min($schedule->amount, $totalPaid);
                $totalPaid -= $paidForThis;
                $schedule->paid_amount = $paidForThis;
                $schedule->status = $paidForThis >= $schedule->amount ? 'paid' : ($paidForThis > 0 ? 'partial' : 'pending');
                if ($schedule->status !== 'paid' && $schedule->due_date && now()->greaterThan($schedule->due_date)) {
                    $schedule->status = 'late';
                }
                $schedule->save();
            }
        }
    }
}
