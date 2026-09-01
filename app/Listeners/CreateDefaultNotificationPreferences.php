<?php

namespace App\Listeners;

use App\Models\UserNotificationPreference;
use Illuminate\Auth\Events\Registered;

class CreateDefaultNotificationPreferences
{
    private array $notificationTypes = [
        '*',
        'contribution',
        'loan',
        'fine',
        'meeting',
        'notice',
        'social_fund',
        'withdrawal',
        'membership',
        'system',
    ];

    public function handle(Registered $event): void
    {
        foreach ($this->notificationTypes as $type) {
            UserNotificationPreference::firstOrCreate(
                ['user_id' => $event->user->id, 'notification_type' => $type],
                ['email' => true, 'in_app' => true]
            );
        }
    }
}
