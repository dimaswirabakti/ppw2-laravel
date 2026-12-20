<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Contact::class);

        $messages = Contact::query()
            ->when($request->query('status') === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($request->query('search'), fn ($query, $term) => $query->where(
                fn ($q) => $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('subject', 'like', "%{$term}%")
            ))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'hasFilter' => $request->anyFilled(['search', 'status']),
        ]);
    }

    public function show(Contact $message): View
    {
        $this->authorize('view', $message);

        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', ['message' => $message]);
    }

    public function destroy(Contact $message): RedirectResponse
    {
        $this->authorize('delete', $message);

        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Pesan dihapus.');
    }
}
