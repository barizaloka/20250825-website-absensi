<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_login()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Log In');
    }

    public function test_register()
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Register');
    }

    public function test_logout()
    {
        $response = $this->get('/logout');

        $response->assertStatus(302);
    }

    public function test_login_failed()
    {
        $response = $this->post('/login-proses', [
            'username' => '',
            'password' => '',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['username', 'password']);
    }
}
