<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GeminiController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:10000'],
        ]);

        $apiKey = config('services.gemini.key');

        if (blank($apiKey)) {
            return response()->json([
                'message' => 'Gemini is not configured. Add GEMINI_API_KEY to your .env file.',
            ], 503);
        }

        $model = config('services.gemini.model', 'gemini-2.5-flash');
        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            rawurlencode($model),
            rawurlencode($apiKey),
        );

        $response = Http::timeout(30)
            ->acceptJson()
            ->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $validated['prompt']],
                        ],
                    ],
                ],
            ]);

        if ($response->failed()) {
            report($response->toException());

            return response()->json([
                'message' => 'Gemini could not complete the request.',
            ], 502);
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');

        if (! is_string($text) || trim($text) === '') {
            return response()->json([
                'message' => 'Gemini returned an empty response.',
            ], 502);
        }

        return response()->json(['text' => $text]);
    }
}
