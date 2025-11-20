<?php

namespace Tests\Feature;

use App\Models\User;
use App\Jobs\SimulateWebhookJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PixFlowTest extends TestCase {
    use RefreshDatabase;

    public function testUserCanCreatePixTransactionSuccessfully(): void {
        Queue::fake();

        $user = User::factory()->create([
            'gateway_provider' => 'subadqa',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $payload = [
            'amount' => 150.00
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/pix', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'transaction' => [
                    'id',
                    'external_id',
                    'amount',
                    'status',
                    'type'
                ]
            ]);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'amount' => 150.00,
            'type' => 'pix',
            'status' => 'pending'
        ]);

        Queue::assertPushed(SimulateWebhookJob::class);
    }

    public function testValidationFailsForInvalidAmount(): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/pix', [
                'amount' => -10
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }
}
