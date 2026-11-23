<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_form_submission_is_persisted(): void
    {
        $this->post('/contact', [
            'name' => 'Ayu',
            'email' => 'ayu@example.com',
            'subject' => 'Portfolio question',
            'message' => 'I would like to learn more about this project.',
        ])
            ->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'email' => 'ayu@example.com',
            'subject' => 'Portfolio question',
            'is_read' => false,
        ]);
    }

    public function test_invalid_contact_form_submission_returns_validation_errors(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
        ])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_invalid_json_contact_submission_returns_422(): void
    {
        $this->postJson('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_contact_rate_limit_returns_429_after_three_requests(): void
    {
        for ($request = 0; $request < 3; $request++) {
            $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.25'])
                ->post('/contact', $this->validContactData())
                ->assertRedirect();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.25'])
            ->post('/contact', $this->validContactData())
            ->assertTooManyRequests()
            ->assertHeader('X-RateLimit-Limit', '3')
            ->assertHeader('Retry-After');
    }

    public function test_only_admin_can_access_contact_management(): void
    {
        $contact = Contact::query()->create([
            'name' => 'Sender',
            'email' => 'sender@example.com',
            'subject' => 'Hello',
            'message' => 'A message from the public contact form.',
            'is_read' => false,
        ]);

        $this->get('/post/contacts')->assertRedirect('/login');
        $this->get('/post/contacts/'.$contact->id)->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/post/contacts')->assertForbidden();
        $this->get('/post/contacts/'.$contact->id)->assertForbidden();

        $this->actingAs($this->admin())->get('/post/contacts')->assertOk();
    }

    public function test_admin_contact_list_is_latest_first_and_paginated_by_ten(): void
    {
        $admin = $this->admin();

        foreach (range(1, 11) as $number) {
            $contact = Contact::query()->create([
                'name' => 'Sender '.$number,
                'email' => 'sender'.$number.'@example.com',
                'subject' => 'Message '.$number,
                'message' => 'Contact message '.$number,
                'is_read' => false,
            ]);

            $contact->forceFill([
                'created_at' => now()->addSeconds($number),
            ])->save();
        }

        $response = $this->actingAs($admin)->get('/post/contacts');

        $response->assertOk()
            ->assertViewHas('contacts', fn ($contacts): bool => $contacts->count() === 10 && $contacts->total() === 11)
            ->assertSeeInOrder(['Sender 11', 'Sender 10'])
            ->assertSee('Belum Dibaca');
    }

    public function test_opening_contact_detail_marks_it_read_and_dashboard_counts_update(): void
    {
        $admin = $this->admin();
        $unread = Contact::query()->create([
            'name' => 'New sender',
            'email' => 'new@example.com',
            'subject' => 'New message',
            'message' => 'This is the full message body.',
            'is_read' => false,
        ]);
        Contact::query()->create([
            'name' => 'Old sender',
            'email' => 'old@example.com',
            'subject' => 'Old message',
            'message' => 'This message has already been read.',
            'is_read' => true,
        ]);

        $this->post('/contact', $this->validContactData())->assertRedirect();

        $this->actingAs($admin)->get('/projects/dashboard')
            ->assertOk()
            ->assertViewHas('totalMessages', 3)
            ->assertViewHas('unreadMessages', 2);

        $this->get('/post/contacts/'.$unread->id)
            ->assertOk()
            ->assertSee('This is the full message body.');

        $this->assertDatabaseHas('contacts', ['id' => $unread->id, 'is_read' => true]);

        $this->get('/projects/dashboard')
            ->assertOk()
            ->assertViewHas('totalMessages', 3)
            ->assertViewHas('unreadMessages', 1);
    }

    /** @return array<string, string> */
    private function validContactData(): array
    {
        return [
            'name' => 'Ayu',
            'email' => 'ayu@example.com',
            'subject' => 'Portfolio question',
            'message' => 'I would like to learn more about this project.',
        ];
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }
}
