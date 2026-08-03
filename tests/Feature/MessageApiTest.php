<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Message;

class MessageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_submit_contact_form()
    {
        $response = $this->postJson('/api/contact', [
            'name' => 'John Doe',
            'phone' => '11999999999',
            'message' => 'Test message',
            'service_interest' => 'Security Cameras'
        ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);

        $this->assertDatabaseHas('messages', [
            'name' => 'John Doe',
            'phone' => '11999999999',
            'message' => 'Test message',
        ]);
    }
}
