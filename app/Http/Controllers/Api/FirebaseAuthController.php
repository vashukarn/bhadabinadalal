<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Firebase\FirebaseAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class FirebaseAuthController extends Controller
{
    public function __construct(private readonly FirebaseAuthService $firebase) {}

    /**
     * Verify a Firebase ID token from a phone-auth flow and mark the
     * authenticated Laravel user's phone as verified if the token's
     * phone_number claim matches their stored phone.
     */
    public function verifyPhone(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id_token' => 'required|string',
        ]);

        if (!$this->firebase->isEnabled()) {
            return response()->json(['ok' => false, 'error' => 'Firebase auth is disabled on this environment.'], 503);
        }

        try {
            $claims = $this->firebase->verifyIdToken($data['id_token']);
        } catch (RuntimeException $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 400);
        }

        $user = $request->user();
        $tokenPhone = $this->normalize($claims['phone_number'] ?? '');
        $userPhone = $this->normalize($user->phone);

        if (!$tokenPhone || $tokenPhone !== $userPhone) {
            return response()->json([
                'ok' => false,
                'error' => 'The phone number on this token does not match your account.',
            ], 422);
        }

        $user->forceFill(['phone_verified_at' => now()])->save();

        return response()->json(['ok' => true]);
    }

    private function normalize(?string $phone): string
    {
        return preg_replace('/\D/', '', (string) $phone) ?? '';
    }
}
