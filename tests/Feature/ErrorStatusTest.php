<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ErrorStatusTest extends TestCase
{
    /** @test */
    public function missing_url_returns_404_with_branding(): void
    {
        $response = $this->get('/505.php');

        $response->assertStatus(404);
        $response->assertSee('<link rel="icon"', false);
        $response->assertSee('img/LogiFlow_logo.jpg', false);
        $response->assertSee('LogiFlow');
        $response->assertSee('Track a delivery');
        $response->assertSee('Page Not Found');
        $response->assertSee('All rights reserved.');
    }

    public function test_forbidden_url_returns_403_with_branding(): void
    {
        Route::get('/_forbidden', function () {
            abort(403, 'Forbidden');
        });

        config(['app.debug' => false]);

        $response = $this->get('/_forbidden');

        $response->assertStatus(403);
        $response->assertSee('<link rel="icon"', false);
        $response->assertSee('LogiFlow');
        $response->assertSee('All rights reserved.');
    }

    public function test_session_expired_returns_419_with_branding(): void
    {
        Route::get('/_session_expired', function () {
            abort(419, 'Session expired');
        });

        config(['app.debug' => false]);

        $response = $this->get('/_session_expired');

        $response->assertStatus(419);
        $response->assertSee('<link rel="icon"', false);
        $response->assertSee('LogiFlow');
        $response->assertSee('All rights reserved.');
    }

    /** @test */
    public function server_error_returns_500_with_branding(): void
    {
        Route::get('/_server_error', function () {
            throw new \RuntimeException('simulated server failure');
        });

        config(['app.debug' => false]);

        $response = $this->get('/_server_error');

        $response->assertStatus(500);
        $response->assertSee('<link rel="icon"', false);
        $response->assertSee('LogiFlow');
        $response->assertSee('All rights reserved.');
        $response->assertSee('Something Went Wrong');
        $response->assertDontSee('RuntimeException');
        $response->assertDontSee('stack trace');
    }
}