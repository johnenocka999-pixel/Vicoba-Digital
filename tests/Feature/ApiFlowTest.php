<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Group;
use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiFlowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected Group $group;

    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);

        $this->user = User::factory()->create();
        $this->user->roles()->attach(Role::where('name', 'member')->first());
        $this->group = Group::create([
            'name' => 'API Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        $this->group->users()->attach($this->user->id, [
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
        $this->token = $this->user->createToken('api-token')->plainTextToken;
    }

    public function test_api_login_returns_token(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $this->user->email,
            'password' => 'password',
        ]);
        $response->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_api_login_fails_with_invalid_credentials(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $this->user->email,
            'password' => 'wrong-password',
        ]);
        $response->assertStatus(422);
    }

    public function test_api_authenticated_endpoints_work(): void
    {
        $response = $this->getJson('/api/v1/users', ['Authorization' => 'Bearer '.$this->token]);
        $response->assertStatus(200);
        $response = $this->getJson('/api/v1/groups', ['Authorization' => 'Bearer '.$this->token]);
        $response->assertStatus(200);
    }

    public function test_api_unauthenticated_request_fails(): void
    {
        $response = $this->getJson('/api/v1/users');
        $response->assertStatus(401);
    }

    public function test_api_audit_logs_endpoint(): void
    {
        AuditLog::create([
            'user_id' => $this->user->id,
            'action_type' => 'LOGIN',
            'model_type' => 'User',
            'model_id' => $this->user->id,
            'description' => 'Test login',
            'ip_address' => '127.0.0.1',
        ]);
        $response = $this->getJson('/api/v1/audit-logs', ['Authorization' => 'Bearer '.$this->token]);
        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_api_notifications_endpoint(): void
    {
        Notification::create([
            'user_id' => $this->user->id,
            'type' => 'info',
            'title' => 'Test notification',
            'message' => 'Test message',
            'status' => 'unread',
        ]);
        $response = $this->getJson('/api/v1/notifications', ['Authorization' => 'Bearer '.$this->token]);
        $response->assertStatus(200);
    }

    public function test_api_logout_revokes_token(): void
    {
        $this->assertDatabaseCount('personal_access_tokens', 1);
        $response = $this->postJson('/api/v1/auth/logout', [], ['Authorization' => 'Bearer '.$this->token]);
        $response->assertStatus(200)->assertJson(['message' => 'Logged out']);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
