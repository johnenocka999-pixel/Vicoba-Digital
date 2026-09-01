<?php
namespace Database\Seeders;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;
class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        Notification::query()->delete();
        $neema = User::where('email', 'neema@gmail.com')->first();
        $baraka = User::where('email', 'baraka@gmail.com')->first();
        $amina = User::where('email', 'amina@gmail.com')->first();
        $david = User::where('email', 'david@gmail.com')->first();
        $grace = User::where('email', 'grace@gmail.com')->first();
        $hussein = User::where('email', 'hussein@gmail.com')->first();
        $oscar = User::where('email', 'oscar@gmail.com')->first();
        $treasurer = User::where('email', 'asha@gmail.com')->first();
        $chairperson = User::where('email', 'rehema@gmail.com')->first();
        $secretary = User::where('email', 'juma@gmail.com')->first();

        $notifications = [
            ['user_id' => $neema->id, 'type' => 'success', 'title' => 'Loan approved', 'message' => 'Your loan of 100,000 TSh has been approved!', 'status' => 'read', 'reference_type' => 'Loan', 'reference_id' => 1, 'created_at' => now()->subMonths(4)],
            ['user_id' => $neema->id, 'type' => 'success', 'title' => 'Loan completed', 'message' => 'Congratulations! Your loan has been fully repaid. Total repaid: 110,000 TSh.', 'status' => 'read', 'reference_type' => 'Loan', 'reference_id' => 1, 'created_at' => now()->subMonths(2)->addWeek(1)],
            ['user_id' => $neema->id, 'type' => 'success', 'title' => 'Social fund received', 'message' => 'Social fund disbursement of 50,000 TSh has been processed for your medical emergency.', 'status' => 'read', 'reference_type' => 'SocialFundDisbursement', 'reference_id' => 1, 'created_at' => now()->subMonths(6)],
            ['user_id' => $baraka->id, 'type' => 'success', 'title' => 'Loan approved', 'message' => 'Your loan of 80,000 TSh has been approved for school fees.', 'status' => 'read', 'reference_type' => 'Loan', 'reference_id' => 2, 'created_at' => now()->subMonths(3)],
            ['user_id' => $baraka->id, 'type' => 'success', 'title' => 'Loan completed', 'message' => 'Congratulations! Your school fees loan has been fully repaid.', 'status' => 'read', 'reference_type' => 'Loan', 'reference_id' => 2, 'created_at' => now()->subWeeks(3)],
            ['user_id' => $baraka->id, 'type' => 'info', 'title' => 'Repayment reminder', 'message' => 'Your next loan repayment is due at the upcoming weekly meeting.', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 2, 'created_at' => now()->subDays(1)],
            ['user_id' => $amina->id, 'type' => 'info', 'title' => 'Loan application submitted', 'message' => 'Your loan application of 150,000 TSh for tailoring equipment has been submitted for review.', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 6, 'created_at' => now()->subDays(2)],
            ['user_id' => $amina->id, 'type' => 'info', 'title' => 'Savings goal update', 'message' => 'Your industrial sewing machine savings goal is at 79% (950,000 / 1,200,000 TSh). Keep going!', 'status' => 'unread', 'reference_type' => 'SavingsGoal', 'reference_id' => 3, 'created_at' => now()->subDays(3)],
            ['user_id' => $david->id, 'type' => 'success', 'title' => 'Loan approved', 'message' => 'Your loan of 150,000 TSh for medical expenses has been approved.', 'status' => 'read', 'reference_type' => 'Loan', 'reference_id' => 3, 'created_at' => now()->subMonths(1)->addWeek(1)],
            ['user_id' => $david->id, 'type' => 'warning', 'title' => 'Repayment overdue', 'message' => 'Your loan repayment installment is overdue. Please settle at the next meeting to avoid additional fines.', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 3, 'created_at' => now()->subDays(2)],
            ['user_id' => $grace->id, 'type' => 'success', 'title' => 'Loan approved', 'message' => 'Your loan of 120,000 TSh for home roof repair has been approved.', 'status' => 'read', 'reference_type' => 'Loan', 'reference_id' => 4, 'created_at' => now()->subMonths(2)],
            ['user_id' => $grace->id, 'type' => 'success', 'title' => 'Repayment received', 'message' => 'Your repayment of 33,000 TSh has been recorded. Remaining balance: 33,000 TSh.', 'status' => 'read', 'reference_type' => 'Loan', 'reference_id' => 4, 'created_at' => now()->subWeeks(1)],
            ['user_id' => $hussein->id, 'type' => 'success', 'title' => 'Loan approved', 'message' => 'Your loan of 200,000 TSh for sewing machine purchase has been approved.', 'status' => 'read', 'reference_type' => 'Loan', 'reference_id' => 5, 'created_at' => now()->subMonths(1)],
            ['user_id' => $hussein->id, 'type' => 'warning', 'title' => 'Repayment overdue', 'message' => 'You have an overdue loan repayment installment. Please settle to avoid additional penalties.', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 5, 'created_at' => now()->subDays(3)],
            ['user_id' => $oscar->id, 'type' => 'info', 'title' => 'Loan application submitted', 'message' => 'Your loan application of 180,000 TSh for dairy cow purchase has been submitted for review.', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 7, 'created_at' => now()->subDays(4)],
            ['user_id' => $treasurer->id, 'type' => 'info', 'title' => 'New loan application', 'message' => 'Amina Rashid has applied for a loan of 150,000 TSh for tailoring equipment.', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 6, 'created_at' => now()->subDays(2)],
            ['user_id' => $treasurer->id, 'type' => 'info', 'title' => 'New loan application', 'message' => 'Oscar Lema has applied for a loan of 180,000 TSh for dairy cow purchase.', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 7, 'created_at' => now()->subDays(4)],
            ['user_id' => $chairperson->id, 'type' => 'info', 'title' => 'Loan pending approval', 'message' => 'Amina Rashid is waiting for loan approval (150,000 TSh).', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 6, 'created_at' => now()->subDays(2)],
            ['user_id' => $chairperson->id, 'type' => 'info', 'title' => 'Loan pending approval', 'message' => 'Oscar Lema is waiting for loan approval (180,000 TSh).', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 7, 'created_at' => now()->subDays(4)],
            ['user_id' => $chairperson->id, 'type' => 'warning', 'title' => 'Overdue repayments', 'message' => '2 members have overdue loan repayments. Review required.', 'status' => 'unread', 'reference_type' => 'Loan', 'reference_id' => 3, 'created_at' => now()->subDays(2)],
            ['user_id' => $secretary->id, 'type' => 'info', 'title' => 'Meeting minutes due', 'message' => 'Please upload minutes for the latest weekly meeting.', 'status' => 'unread', 'reference_type' => 'Meeting', 'reference_id' => 9, 'created_at' => now()->subHours(6)],
            ['user_id' => $secretary->id, 'type' => 'info', 'title' => 'Action task reminder', 'message' => 'You have a pending action task: Update meeting minutes. Due in 2 days.', 'status' => 'unread', 'reference_type' => 'MeetingActionTask', 'reference_id' => 1, 'created_at' => now()->subHours(4)],
        ];
        foreach ($notifications as $n) {
            Notification::create($n);
        }
    }
}
