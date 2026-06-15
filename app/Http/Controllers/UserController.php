<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(): View
    {
        return view('users.index');
    }

    /**
     * Display the specified user's profile.
     */
    public function profile(): View
    {
        return view('profile.index');
    }

    /**
     * Update the specified user's profile.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'telegram_chat_id' => 'nullable|string|max:255',
            'current_password' => 'nullable|string',
            'password' => 'nullable|confirmed|min:8',
        ]);

        // Update name
        if (isset($validated['name'])) {
            $user->name = $validated['name'];
        }

        // Update Telegram Chat ID
        if (isset($validated['telegram_chat_id'])) {
            $user->telegram_chat_id = $validated['telegram_chat_id'] ?: null;
        }

        // Change password
        if (!empty($validated['password'])) {
            // Validate current password is provided
            if (empty($validated['current_password'])) {
                return response()->json([
                    'message' => 'Current password is required to change password',
                    'errors' => ['current_password' => ['Current password is required to change password']]
                ], 422);
            }

            // Verify current password
            if (!Hash::check($validated['current_password'], $user->password)) {
                return response()->json([
                    'message' => 'Current password is incorrect',
                    'errors' => ['current_password' => ['Current password is incorrect']]
                ], 422);
            }

            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // Send Telegram notification for password change (after saving)
        if (!empty($validated['password']) && $user->telegram_chat_id) {
            try {
                $telegramService = app(TelegramService::class);
                $message = sprintf(
                    "🔐 <b>Password Diubah</b>\n\n" .
                    "Password Anda telah berhasil diubah pada %s.\n\n" .
                    "Jika Anda tidak melakukan perubahan ini, segera hubungi administrator.",
                    now()->format('d M Y, H:i')
                );
                $telegramService->sendMessage($user->telegram_chat_id, $message);
            } catch (\Exception $e) {
                \Log::warning('Failed to send password change notification', [
                    'error' => $e->getMessage()
                ]);
                // Don't fail the request if Telegram notification fails
            }
        }

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'telegram_chat_id' => $user->telegram_chat_id,
            ]
        ]);
    }
}
