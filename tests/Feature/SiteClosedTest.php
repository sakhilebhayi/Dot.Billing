<?php

namespace Tests\Feature;

use Tests\TestCase;

class SiteClosedTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['closure.closed' => true]);
    }

    public function test_every_page_answers_gone_with_the_closure_notice(): void
    {
        foreach (['/', '/login', '/register', '/forgot-password', '/dashboard', '/no-such-page'] as $path) {
            $this->get($path)->assertStatus(410)
                ->assertSee('Dot.Billing has closed')
                ->assertSee('privacy@infodot.co.za')
                ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }
    }

    public function test_sign_in_and_password_reset_accept_nothing(): void
    {
        $this->post('/login', ['email' => 'someone@example.com', 'password' => 'x'])->assertStatus(410);
        $this->post('/forgot-password', ['email' => 'someone@example.com'])->assertStatus(410);
    }

    public function test_the_api_answers_gone_as_json(): void
    {
        $this->getJson('/api/user')->assertStatus(410)->assertJson(['error' => 'closed']);
    }

    public function test_the_health_check_still_answers(): void
    {
        $this->get('/up')->assertOk();
    }
}
