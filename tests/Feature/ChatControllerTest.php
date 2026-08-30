<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatControllerTest extends TestCase
{
    public function test_chat_route_sends_message_to_gemini_and_returns_reply(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Halo, saya siap membantu!'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/api/chat', ['message' => 'Halo ada yang bisa bantu?']);

        $response->assertOk()
            ->assertJsonPath('reply', 'Halo, saya siap membantu!');

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent')
                && isset($request['contents'][0]['parts'][0]['text']);
        });
    }

    public function test_chat_route_falls_back_to_next_available_model_when_primary_is_unavailable(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent*' => Http::response([
                'error' => ['message' => 'Model not found'],
            ], 404),
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Balasan dari model cadangan!'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/api/chat', ['message' => 'Coba fallback']);

        $response->assertOk()
            ->assertJsonPath('reply', 'Balasan dari model cadangan!');
    }
}
