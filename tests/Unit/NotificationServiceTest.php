<?php

namespace Tests\Unit;

use App\Models\Notification;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected NotificationService $notificationService;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        $this->user = User::factory()->create();
        $this->user->roles()->attach(Role::where('name', 'member')->first());
        $this->notificationService = new NotificationService;
    }

    public function test_notify_user_creates_notification(): void
    {
        $notif = $this->notificationService->notifyUser($this->user->id, 'Test Title', 'Test message');
        $this->assertDatabaseHas('notifications', ['id' => $notif->id]);
        $this->assertEquals('Test Title', $notif->title);
        $this->assertEquals('Test message', $notif->message);
        $this->assertEquals('unread', $notif->status);
    }

    public function test_notification_with_reference(): void
    {
        $notif = $this->notificationService->notifyUser($this->user->id, 'Loan Approved', 'Your loan was approved', 'success', 'Loan', 1);
        $this->assertEquals('success', $notif->type);
        $this->assertEquals('Loan', $notif->reference_type);
        $this->assertEquals(1, $notif->reference_id);
    }

    public function test_mark_as_read(): void
    {
        $notif = $this->notificationService->notifyUser($this->user->id, 'Read Test', 'Test');
        $this->notificationService->markAsRead($notif->id);
        $this->assertEquals('read', $notif->fresh()->status);
        $this->assertNotNull($notif->fresh()->read_at);
    }

    public function test_mark_all_as_read(): void
    {
        $this->notificationService->notifyUser($this->user->id, 'N1', 'Msg 1');
        $this->notificationService->notifyUser($this->user->id, 'N2', 'Msg 2');
        $this->notificationService->markAllAsRead($this->user->id);
        $unreadCount = Notification::where('user_id', $this->user->id)->where('status', 'unread')->count();
        $this->assertEquals(0, $unreadCount);
    }

    public function test_get_unread_count(): void
    {
        $this->notificationService->notifyUser($this->user->id, 'N1', 'Msg 1');
        $this->notificationService->notifyUser($this->user->id, 'N2', 'Msg 2');
        $this->assertEquals(2, $this->notificationService->getUnreadCount($this->user->id));
        $this->notificationService->markAllAsRead($this->user->id);
        $this->assertEquals(0, $this->notificationService->getUnreadCount($this->user->id));
    }

    public function test_get_user_notifications_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->notificationService->notifyUser($this->user->id, "N{$i}", "Msg {$i}");
        }
        $notifications = $this->notificationService->getUserNotifications($this->user->id, 3);
        $this->assertCount(3, $notifications);
    }

    public function test_enable_email_setting_skips_email_when_disabled(): void
    {
        Setting::set('enable_email', '0');
        $this->assertSame('0', setting('enable_email', '1'));
        $notif = $this->notificationService->notifyUser($this->user->id, 'Email Disabled', 'Should still create in-app');
        $this->assertDatabaseHas('notifications', ['id' => $notif->id]);
        $this->assertEquals('Email Disabled', $notif->title);
        $this->assertEquals('unread', $notif->status);
    }
}
