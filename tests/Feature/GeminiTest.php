<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeminiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_requires_gemini_configuration(): void
    {
        config(['services.gemini.key' => null]);

        $this->postJson('/api/gemini', ['prompt' => 'Hello'])
            ->assertServiceUnavailable()
            ->assertJsonPath('message', 'Gemini is not configured. Add GEMINI_API_KEY to your .env file.');
    }

    public function test_it_returns_geminis_generated_text(): void
    {
        config([
            'services.gemini.key' => 'test-key',
            'services.gemini.model' => 'gemini-test-model',
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Hello from Gemini']]]],
                ],
            ]),
        ]);

        $this->postJson('/api/gemini', ['prompt' => 'Hello'])
            ->assertOk()
            ->assertJson(['text' => 'Hello from Gemini']);

        Http::assertSent(fn ($request) => str_contains($request->url(), 'key=test-key')
            && $request['contents'][0]['parts'][0]['text'] === 'Hello');
    }
}
