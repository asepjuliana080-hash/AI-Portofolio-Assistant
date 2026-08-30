<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $userMessage = trim((string) $request->input('message', ''));

        if ($userMessage === '') {
            return response()->json(['reply' => 'Tulis pertanyaan dulu agar saya bisa membalas.'], 422);
        }

        $apiKey = env('GEMINI_API_KEY') ?: config('services.gemini.api_key');

        if (!$apiKey) {
            return response()->json([
                'reply' => 'Waduh! Kunci API (GEMINI_API_KEY) belum terbaca di file .env Anda.'
            ], 500);
        }

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => "Kamu adalah AI Assistant website portofolio pribadi seorang developer bernama Dragon. Jawablah pertanyaan user berikut dengan ramah dan sangat singkat: {$userMessage}"
                        ],
                    ],
                ],
            ],
        ];

        $modelCandidates = config('services.gemini.models', ['gemini-2.5-flash', 'gemini-2.5-flash-lite']);
        $modelCandidates = array_values(array_filter(array_map('trim', $modelCandidates)));

        if (empty($modelCandidates)) {
            $modelCandidates = ['gemini-2.5-flash', 'gemini-2.5-flash-lite'];
        }

        $lastError = null;

        foreach ($modelCandidates as $model) {
            $response = Http::acceptJson()->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                $payload
            );

            if ($response->successful()) {
                $aiReply = data_get($response->json(), 'candidates.0.content.parts.0.text');

                if ($aiReply) {
                    return response()->json(['reply' => $aiReply]);
                }
            }

            $lastError = $response->json('error.message') ?? 'Gagal terhubung ke Gemini API.';
        }

        return response()->json([
            'reply' => 'Pesan Error dari Google: ' . $lastError
        ], 500);
    }
}