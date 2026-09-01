<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            GroupSeeder::class,
            SettingSeeder::class,
            ContributionSeeder::class,
            LoanSeeder::class,
            LedgerSeeder::class,
            MeetingSeeder::class,
            MeetingAgendaSeeder::class,
            FineSeeder::class,
            NoticeSeeder::class,
            SavingsGoalSeeder::class,
            SocialFundDisbursementSeeder::class,
            JoinRequestSeeder::class,
            LoanGuarantorSeeder::class,
            WithdrawalRequestSeeder::class,
            LipaNambaPaymentSeeder::class,
            AuditSeeder::class,
            NotificationSeeder::class,
            ChatMessageSeeder::class,
            ConversationSeeder::class,
            UserNotificationPreferenceSeeder::class,
        ]);
    }
}
