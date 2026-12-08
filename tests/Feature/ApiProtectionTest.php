<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiProtectionTest extends TestCase
{
    public function test_protected_api_routes_reject_unauthenticated_requests(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }
}
