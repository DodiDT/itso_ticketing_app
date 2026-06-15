<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request): JsonResponse
    {
        // Allow all authenticated users to view user list
        // Admin check is done via middleware for write operations
        
        $query = User::query();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Filter by role
        if ($request->has('is_admin')) {
            $query->where('is_admin', $request->boolean('is_admin'));
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $users = $query->paginate($perPage);

        // Add tickets count and append telegram_chat_id
        $users->getCollection()->transform(function ($user) {
            $user->tickets_count = $user->assignedTickets()->count();
            $user->telegram_chat_id = $user->telegram_chat_id;
            return $user;
        });

        return response()->json($users);
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request): JsonResponse
    {
        // Double-check admin authorization (middleware should handle this)
        if (!auth()->user()->is_admin) {
            return response()->json(['message' => 'Unauthorized. Admin privileges required.'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'telegram_chat_id' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'is_admin' => $validated['is_admin'] ?? false,
            'is_active' => $validated['is_active'] ?? true,
            'telegram_chat_id' => $validated['telegram_chat_id'] ?? null,
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user,
        ], 201);
    }

    /**
     * Generate secure random password
     */
    private function generateSecurePassword(int $length = 12): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $password;
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): JsonResponse
    {
        $user->loadCount(['assignedTickets as tickets_count']);

        return response()->json($user);
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        // Double-check admin authorization (middleware should handle this)
        if (!auth()->user()->is_admin) {
            return response()->json(['message' => 'Unauthorized. Admin privileges required.'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'username' => 'sometimes|required|string|max:255|unique:users,username,' . $user->id,
            'telegram_chat_id' => 'nullable|string|max:255',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Username is immutable - do not update
        unset($validated['username']);

        $user->update($validated);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user->fresh(),
        ]);
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user): JsonResponse
    {
        // Double-check admin authorization (middleware should handle this)
        if (!auth()->user()->is_admin) {
            return response()->json(['message' => 'Unauthorized. Admin privileges required.'], 403);
        }

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return response()->json([
                'message' => 'You cannot delete yourself',
            ], 403);
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }

    /**
     * Reset password for specified user.
     */
    public function resetPassword(Request $request, User $user): JsonResponse
    {
        // Double-check admin authorization (middleware should handle this)
        if (!auth()->user()->is_admin) {
            return response()->json(['message' => 'Unauthorized. Admin privileges required.'], 403);
        }

        // Generate new secure password
        $password = $this->generateSecurePassword();

        $user->update([
            'password' => Hash::make($password),
        ]);

        return response()->json([
            'message' => 'Password reset successfully',
            'password' => $password, // Return password only once
        ]);
    }

    /**
     * Get user statistics.
     */
    public function stats(User $user): JsonResponse
    {
        $stats = $user->getStats();

        return response()->json($stats);
    }

    /**
     * Get user preferences.
     */
    public function preferences(User $user): JsonResponse
    {
        $preferences = $user->getPreferences();

        return response()->json($preferences);
    }

    /**
     * Update user preferences.
     */
    public function updatePreferences(Request $request, User $user): JsonResponse
    {
        // Double-check admin authorization (middleware should handle this)
        if (!auth()->user()->is_admin) {
            return response()->json(['message' => 'Unauthorized. Admin privileges required.'], 403);
        }

        $validated = $request->validate([
            'email_notifications' => 'boolean',
            'desktop_notifications' => 'boolean',
            'auto_refresh' => 'boolean',
        ]);

        $preferences = array_merge($user->getPreferences(), $validated);
        $user->update(['preferences' => $preferences]);

        return response()->json([
            'message' => 'Preferences updated successfully',
            'preferences' => $user->getPreferences(),
        ]);
    }
}
