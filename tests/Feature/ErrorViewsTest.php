<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorViewsTest extends TestCase
{
    public function test_missing_page_renders_404_with_logo_favicon_and_footer(): void
    {
        $response = $this->get('/mazi');

        $response->assertStatus(404);
        $response->assertSee('<link rel="icon"', false);
        $response->assertSee('img/LogiFlow_logo.jpg', false);
        $response->assertSee('LogiFlow');
        $response->assertSee('Track a delivery');
        $response->assertSee('Page Not Found');
        $response->assertSee('All rights reserved.');
    }

    public function test_server_error_renders_500_with_logo_and_footer(): void
    {
        Route::get('/_error_view_test_throw', function () {
            throw new \RuntimeException('simulated server failure');
        });

        config(['app.debug' => false]);

        $response = $this->get('/_error_view_test_throw');

        $response->assertStatus(500);
        $response->assertSee('<link rel="icon"', false);
        $response->assertSee('img/LogiFlow_logo.jpg', false);
        $response->assertSee('LogiFlow');
        $response->assertSee('All rights reserved.');
        $response->assertSee('Something Went Wrong');
    }

    public function test_unauthorized_renders_403_with_logo_and_footer(): void
    {
        Route::get('/_error_view_test_forbidden', function () {
            abort(403, 'Forbidden');
        });

        config(['app.debug' => false]);

        $response = $this->get('/_error_view_test_forbidden');

        $response->assertStatus(403);
        $response->assertSee('<link rel="icon"', false);
        $response->assertSee('img/LogiFlow_logo.jpg', false);
        $response->assertSee('LogiFlow');
        $response->assertSee('All rights reserved.');
    }

    public function test_session_expired_renders_419_with_logo_and_footer(): void
    {
        Route::get('/_error_view_test_419', function () {
            abort(419, 'Session expired');
        });

        config(['app.debug' => false]);

        $response = $this->get('/_error_view_test_419');

        $response->assertStatus(419);
        $response->assertSee('<link rel="icon"', false);
        $response->assertSee('LogiFlow');
        $response->assertSee('All rights reserved.');
    }
}
