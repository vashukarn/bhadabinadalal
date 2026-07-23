<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IntakeCapture;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IntakeCaptureController extends Controller
{
    /**
     * Receive a captured listing from the Chrome extension. The extension
     * authenticates by sending the static INTAKE_API_TOKEN as a bearer token —
     * checked by IntakeTokenAuth middleware before this method runs.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'text' => 'required|string|min:30|max:10000',
            'source_url' => 'nullable|url|max:500',
            'source_kind' => 'nullable|string|max:30',
            'captured_by_email' => 'nullable|email|max:255',
        ]);

        $capture = IntakeCapture::create([
            'payload_text' => $data['text'],
            'source_url' => $data['source_url'] ?? null,
            'source_kind' => $data['source_kind'] ?? 'unknown',
            'captured_by_email' => $data['captured_by_email'] ?? null,
        ]);

        return response()->json([
            'ok' => true,
            'id' => $capture->id,
            'message' => 'Captured. Process via the bulk-intake page.',
        ], 201);
    }
}
