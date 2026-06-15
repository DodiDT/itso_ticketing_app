<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NoteController extends Controller
{
    /**
     * Get notes for a ticket with pagination.
     */
    public function index(Request $request, Ticket $ticket): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);
        
        $totalNotes = $ticket->notes()->count();
        $notes = $ticket->notes()
            ->with('user')
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'notes' => $notes,
            'page' => $page,
            'per_page' => $perPage,
            'total' => $totalNotes,
            'has_more' => ($page * $perPage) < $totalNotes,
        ]);
    }

    /**
     * Store a new note.
     */
    public function store(Request $request, Ticket $ticket): JsonResponse
    {
        $validated = $request->validate([
            'note' => 'required|string',
            'is_internal' => 'boolean',
        ]);

        $note = Note::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'note' => $validated['note'],
            'is_internal' => $validated['is_internal'] ?? false,
        ]);

        $note->load('user');

        return response()->json([
            'message' => 'Note added successfully',
            'note' => $note,
        ], 201);
    }

    /**
     * Update a note.
     */
    public function update(Request $request, Note $note): JsonResponse
    {
        $validated = $request->validate([
            'note' => 'required|string',
        ]);

        $note->update($validated);
        $note->load('user');

        return response()->json([
            'message' => 'Note updated successfully',
            'note' => $note,
        ]);
    }

    /**
     * Delete a note.
     */
    public function destroy(Note $note): JsonResponse
    {
        $note->delete();

        return response()->json([
            'message' => 'Note deleted successfully',
        ]);
    }
}
