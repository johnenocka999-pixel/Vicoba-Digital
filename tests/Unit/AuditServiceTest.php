<?php

namespace Tests\Unit;

use App\Models\Role;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditServiceTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected AuditService $auditService;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        $this->user = User::factory()->create();
        $this->user->roles()->attach(Role::where('name', 'member')->first());
        $this->actingAs($this->user);
        $this->auditService = new AuditService;
    }

    public function test_log_creates_audit_entry(): void
    {
        $log = $this->auditService->log('CREATE', 'TestModel', 1, 'Test action');
        $this->assertDatabaseHas('audit_logs', ['id' => $log->id, 'action_type' => 'CREATE']);
        $this->assertEquals('CREATE', $log->action_type);
        $this->assertEquals('Test action', $log->description);
    }

    public function test_log_stores_user_id(): void
    {
        $log = $this->auditService->log('LOGIN', 'User', $this->user->id, 'User logged in');
        $this->assertEquals($this->user->id, $log->user_id);
    }

    public function test_log_stores_old_and_new_values(): void
    {
        $old = ['status' => 'pending'];
        $new = ['status' => 'active'];
        $log = $this->auditService->log('UPDATE', 'Loan', 1, 'Status changed', $old, $new);
        $this->assertEquals($old, $log->old_values);
        $this->assertEquals($new, $log->new_values);
    }

    public function test_log_financial_event(): void
    {
        $log = $this->auditService->logFinancialEvent('CREATE', 'Contribution', 1, [], ['amount' => 5000]);
        $this->assertEquals('CREATE', $log->action_type);
        $this->assertStringContainsString('Financial', $log->description);
    }

    public function test_log_user_event(): void
    {
        $log = $this->auditService->logUserEvent($this->user->id, 'LOGOUT', 'User logged out');
        $this->assertEquals('LOGOUT', $log->action_type);
        $this->assertEquals('User', $log->model_type);
    }

    public function test_audit_log_has_timestamps(): void
    {
        $log = $this->auditService->log('CREATE', 'Group', 1, 'Group created');
        $this->assertNotNull($log->created_at);
        $this->assertNotNull($log->updated_at);
    }
}
