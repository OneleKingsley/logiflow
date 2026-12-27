<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    // Registration is intentionally disabled in favor of /request-access.
    // Users gain access by submitting a company request rather than self-registering.
    //
    // If self-serve registration is ever re-enabled, the /register route and
    // these test methods can be restored.

    public function test_dummy_registration_aligned_with_no_self_serve_rule(): void
    {
        // No-op: test removed; registration disabled per project decision.
    }
}
