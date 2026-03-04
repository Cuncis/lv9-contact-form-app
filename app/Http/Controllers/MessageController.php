<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');   // all | unread | read
        $status = $request->get('status');           // new | in_progress | resolved | archived
        $search = $request->get('search');

        $query = ContactMessage::query()
            ->search($search)
            ->byStatus($status)
            ->when($filter === 'unread', fn($q) => $q->unread())
            ->when($filter === 'read',   fn($q) => $q->read())
            ->latest();

        $messages = $query->paginate(20)->withQueryString();

        // Counts for the sidebar badges
        $counts = [
            'all'    => ContactMessage::count(),
            'unread' => ContactMessage::unread()->count(),
            'read'   => ContactMessage::read()->count(),
        ];

        // Status breakdown
        $statusCounts = ContactMessage::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('admin.messages.index', compact(
            'messages',
            'filter',
            'status',
            'search',
            'counts',
            'statusCounts'
        ));
    }

    /**
     * Display the specified resource.
     */
    public function show(ContactMessage $message)
    {
        // Auto-mark as read when opened
        $message->markAsRead();

        return view('admin.messages.show', compact('message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }

    public function toggleRead(ContactMessage $message)
    {
        if ($message->read) {
            $message->markAsUnread();
            $label = 'Marked as unread';
        } else {
            $message->markAsRead();
            $label = 'Marked as read';
        }
        return back()->with('success', $label);
    }

    public function updateStatus(Request $request, ContactMessage $message)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,resolved,archived',
        ]);

        $message->update($validated);

        return back()->with('success', 'Note saved.');
    }

    public function bulk(Request $request)
    {
        $validated = $request->validate([
            'ids'    => ['required', 'array'],
            'ids.*'  => ['integer', 'exists:contact_messages,id'],
            'action' => ['required', 'in:read,unread,archive,delete'],
        ]);

        $messages = ContactMessage::whereIn('id', $validated['ids'])->get();
        $count    = $messages->count();

        match ($validated['action']) {
            'read'    => $messages->each->markAsRead(),
            'unread'  => $messages->each->markAsUnread(),
            'archive' => $messages->each->update(['status' => ContactMessage::STATUS_ARCHIVED]),
            'delete'  => $messages->each->delete(),
        };

        return redirect()->route('admin.messages.index')
            ->with('success', "{$count} message(s) updated.");
    }
}
