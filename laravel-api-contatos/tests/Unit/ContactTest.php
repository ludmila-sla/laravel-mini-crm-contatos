<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
class ContactTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $contact;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);

        $this->contact = Contact::factory()->create();
    }

    public function test_can_create_contact()
    {
        $data = [
            'name' => 'Teste',
            'email' => 'teste@example.com',
            'phone' => '11988888888',
        ];

        $response = $this->postJson('/api/contacts', $data);
        $response->assertStatus(201)
            ->assertJsonFragment(['email' => 'teste@example.com']);
    }
    public function test_can_list_contacts()
    {
        $response = $this->getJson('/api/contacts');
        $response->assertStatus(200)
            ->assertJsonFragment(['email' => $this->contact->email]);
    }

    public function test_can_show_contact()
    {
        $response = $this->getJson("/api/contacts/{$this->contact->id}");
        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $this->contact->id]);
    }

    public function test_can_update_contact()
    {
        $data = ['name' => 'Nome Atualizado'];
        $response = $this->putJson("/api/contacts/{$this->contact->id}", $data);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Nome Atualizado']);
    }

    public function test_can_soft_delete_contact()
    {
        $response = $this->deleteJson("/api/contacts/{$this->contact->id}");
        $response->assertStatus(200);
    }

    public function test_can_dispatch_process_score_job()
    {
        $response = $this->postJson("/api/contacts/{$this->contact->id}/process-score");
        $response->assertStatus(200)
            ->assertJsonStructure([
                'message'
            ])
            ->assertJson(['message' => 'Score processing dispatched']);
    }
    protected function tearDown(): void
    {
        Contact::truncate();
        parent::tearDown();
    }
}
