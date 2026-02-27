<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class UserTest extends TestCase
{
    /**
     * Test the users page displays correctly with mocked API data.
     */
    public function test_users_page_displays_api_data(): void
    {
        Cache::forget('fakestore_users');

        Http::fake([
            'fakestoreapi.com/users' => Http::response([
                [
                    'name' => ['firstname' => 'John', 'lastname' => 'Doe'],
                    'email' => 'john@example.com'
                ],
                [
                    'name' => ['firstname' => 'Jane', 'lastname' => 'Smith'],
                    'email' => 'jane@example.com'
                ]
            ], 200)
        ]);

        $response = $this->get('/users');

        $response->assertStatus(200);
        $response->assertSee('John Doe');
        $response->assertSee('john@example.com');
        $response->assertSee('Jane Smith');
        $response->assertSee('jane@example.com');
    }

    /**
     * Test caching of API data.
     */
    public function test_user_data_is_cached(): void
    {
        Cache::forget('fakestore_users');

        Http::fake([
            'fakestoreapi.com/users' => Http::sequence()
                ->push([['name' => ['firstname' => 'Cached', 'lastname' => 'User'], 'email' => 'cached@example.com']], 200)
                ->push([['name' => ['firstname' => 'New', 'lastname' => 'User'], 'email' => 'new@example.com']], 200)
        ]);

        // First call should fetch from API
        $this->get('/users');
        $this->assertTrue(Cache::has('fakestore_users'));

        // Second call should use cache
        $response = $this->get('/users');
        $response->assertSee('Cached User');
        $response->assertDontSee('New User');

        Http::assertSentCount(1);
    }
}
