<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        ContactMessage::query()->create($validated);
        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Thanks for reaching out! Your message has been received.',
        ]);

        return back();
    }

    public function index(): Response
    {
        $messages = ContactMessage::query()->latest()->get();

        return Inertia::render('messages/Index', [
            'messages' => $messages->map(static fn (ContactMessage $message): array => [
                'id' => $message->id,
                'name' => $message->name,
                'email' => $message->email,
                'subject' => $message->subject,
                'message' => $message->message,
                'is_read' => $message->is_read,
                'read_at' => $message->read_at?->toIso8601String(),
                'created_at' => $message->created_at?->toIso8601String(),
            ]),
            'totalCount' => $messages->count(),
            'unreadCount' => $messages->where('is_read', false)->count(),
        ]);
    }

    public function markAsRead(ContactMessage $message): RedirectResponse
    {
        if (! $message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return back();
    }
}
