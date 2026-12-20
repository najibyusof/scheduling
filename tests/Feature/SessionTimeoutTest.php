<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SessionTimeoutTest extends TestCase
{
    private const EXPIRED_MESSAGE = 'Your session has expired. Please log in again.';

    public function test_page_request_with_expired_session_redirects_to_login(): void
    {
        $response = $this->get('/admin/timetable/view');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('message', self::EXPIRED_MESSAGE);
    }

    public function test_expired_session_on_api_route_keeps_default_api_json_response(): void
    {
        Route::middleware('auth')->get('/api/session-timeout-test', fn () => 'ok');

        $response = $this->getJson('/api/session-timeout-test');

        $response->assertStatus(401);
        $response->assertExactJson([
            'message' => 'Unauthenticated.',
        ]);
    }

    public function test_ajax_request_with_expired_session_returns_401_json(): void
    {
        $response = $this->get('/admin/timetable/view', [
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'message' => self::EXPIRED_MESSAGE,
            'redirect' => route('login'),
        ]);
    }

    public function test_ajax_request_with_expired_token_returns_419_json(): void
    {
        $this->app['env'] = 'local';

        $response = $this->post('/admin/timetable/view', [
            '_token' => 'expired-token',
        ], [
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(419);
        $response->assertJson([
            'message' => self::EXPIRED_MESSAGE,
            'redirect' => route('login'),
        ]);
    }

    public function test_form_post_with_expired_token_redirects_to_login(): void
    {
        $this->app['env'] = 'local';

        $response = $this->post('/admin/timetable/view', [
            '_token' => 'expired-token',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('message', self::EXPIRED_MESSAGE);
    }

    public function test_form_post_with_expired_session_redirects_to_login(): void
    {
        $response = $this->post('/admin/timetable/view', []);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('message', self::EXPIRED_MESSAGE);
    }
}
