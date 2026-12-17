<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_guest_redirects_to_login()
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }

    public function test_login_page_and_locale_switch()
    {
        $this->get('/login')->assertStatus(200);

        $this->from('/login')
            ->get('/locale/en')
            ->assertRedirect('/login')
            ->assertSessionHas('gearsense_locale', 'en');

        $this->from('/login')
            ->get('/locale/id')
            ->assertRedirect('/login')
            ->assertSessionHas('gearsense_locale', 'id');
    }
}
