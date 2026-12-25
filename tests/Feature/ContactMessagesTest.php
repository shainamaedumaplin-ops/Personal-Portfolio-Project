<?php

use App\Models\ContactMessage;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function createContactInboxOwner(): User
{
    $owner = User::factory()->create();
    $owner->forceFill(['role' => 'owner'])->save();

    return $owner;
}

test('visitors can submit a contact message without a subject', function () {
    $this->from(route('home'))->post(route('contact.store'), [
        'name' => 'A Visitor',
        'email' => 'visitor@example.com',
        'message' => 'I would like to know more about your work.',
    ])->assertRedirect(route('home'));

    $this->assertDatabaseHas('contact_messages', [
        'name' => 'A Visitor',
        'email' => 'visitor@example.com',
        'subject' => null,
        'message' => 'I would like to know more about your work.',
        'is_read' => false,
        'read_at' => null,
    ]);
});

test('contact submissions validate required fields and email format', function () {
    $this->from(route('home'))->post(route('contact.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'message' => '',
    ])->assertRedirect(route('home'))
        ->assertSessionHasErrors(['name', 'email', 'message']);

    expect(ContactMessage::query()->count())->toBe(0);
});

test('guests and non-owners cannot access the private inbox', function () {
    $message = ContactMessage::query()->create([
        'name' => 'A Visitor',
        'email' => 'visitor@example.com',
        'message' => 'A private message.',
    ]);

    $this->get(route('messages.index'))->assertRedirect(route('login'));
    $this->patch(route('messages.read', $message))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create());

    $this->get(route('messages.index'))->assertForbidden();
    $this->patch(route('messages.read', $message))->assertForbidden();
});

test('the owner can view messages and mark them as read', function () {
    $this->actingAs(createContactInboxOwner());

    $olderMessage = ContactMessage::query()->create([
        'name' => 'Earlier sender',
        'email' => 'earlier@example.com',
        'subject' => 'Earlier subject',
        'message' => 'An older message.',
    ]);
    $olderMessage->forceFill(['created_at' => now()->subDay()])->save();

    $latestMessage = ContactMessage::query()->create([
        'name' => 'Latest sender',
        'email' => 'latest@example.com',
        'message' => 'The newest message.',
    ]);

    $this->get(route('messages.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('messages/Index')
            ->has('messages', 2)
            ->where('messages.0.id', $latestMessage->id)
            ->where('messages.0.is_read', false)
            ->where('messages.1.subject', 'Earlier subject')
            ->where('totalCount', 2)
            ->where('unreadCount', 2)
            ->where('unreadMessagesCount', 2),
        );

    $this->from(route('messages.index'))
        ->patch(route('messages.read', $latestMessage))
        ->assertRedirect(route('messages.index'));

    expect($latestMessage->fresh()->is_read)->toBeTrue()
        ->and($latestMessage->fresh()->read_at)->not->toBeNull();
});
