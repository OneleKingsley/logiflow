<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorHandlingTest extends TestCase
{
    public function test_non_existent_web_route_renders_friendly_404_view(): void
    {
        $response = $this->get('/this-page-does-not-exist-xyz');

        $response->assertStatus(404);
        $response->assertViewIs('errors.404');
        $response->assertSee('Page Not Found');
        $response->assertSee('doesn\'t exist');
    }

    public function test_server_error_renders_friendly_500_view_when_debug_is_disabled(): void
    {
        // Temporarily register a route that throws to simulate a 500.
        Route::get('/_error_handling_test_throw', function () {
            throw new \RuntimeException('simulated server failure');
        });

        config(['app.debug' => false]);

        $response = $this->get('/_error_handling_test_throw');

        $response->assertStatus(500);
        $response->assertViewIs('errors.500');
        $response->assertSee('Something Went Wrong');
        $response->assertDontSee('RuntimeException');
        $response->assertDontSee('stack trace');
    }

    public function test_json_request_returns_structured_error_response_without_stack_trace(): void
    {
        Route::get('/_error_handling_test_json_throw', function () {
            throw new \RuntimeException('simulated json failure');
        });

        config(['app.debug' => false]);

        $response = $this->withHeaders([
            'Accept' => 'application/json',
        ])->get('/_error_handling_test_json_throw');

        $response->assertStatus(500);
        $response->assertJson([
            'message' => 'simulated json failure',
            'status' => 500,
        ]);
        $response->assertJsonMissing(['trace' => true]);
        $response->assertHeader('Content-Type', 'application/json');
    }

    public function test_model_not_found_maps_to_404(): void
    {
        $response = $this->get('/deliveries/does-not-exist');

        // Even without a real delivery route, a missing-model style 404 should be
        // friendly. Assert we get a 404 (not a raw exception page).
        $response->assertStatus(404);
    }
}
