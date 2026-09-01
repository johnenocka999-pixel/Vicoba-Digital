<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_route_not_defined_in_single_group_mode(): void
    {
        $this->assertFalse(app('router')->has('admin.groups.members.transfer'));
    }
}
