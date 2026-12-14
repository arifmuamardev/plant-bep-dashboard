<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LlmService
{
    protected ?string $apiKey;
    protected string $model;
    protected string $endpointUri = 'https://generativelanguage.googleapis.com/v1beta/models/';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->model = config('services.gemini.model', 'gemini-1.5-flash');
    }

    /**
     * Generate content from Gemini API using raw turns structure.
     *
     * @param array $contents Conversational history turns
     * @param string|null $systemInstruction Global rules for the AI
     * @return string Generated markdown text
     */
    public function generateText(array $contents, ?string $systemInstruction = null): string
    {
        if (!config('services.gemini.enabled', false)) {
            return 'AI Copilot is disabled. No research context was sent to an external service.';
        }

        if (empty($this->apiKey)) {
            Log::warning('Gemini API key is not configured. Returning fallback helper message.');
            return $this->getFallbackMessage();
        }

        try {
            $url = "{$this->endpointUri}{$this->model}:generateContent?key={$this->apiKey}";

            $payload = [
                'contents' => $contents,
                'generationConfig' => [
                    'temperature' => 0.2,
                    'maxOutputTokens' => 2048,
                ]
            ];

            if ($systemInstruction) {
                $payload['systemInstruction'] = [
                    'parts' => [
                        ['text' => $systemInstruction]
                    ]
                ];
            }

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->timeout(15)
            ->post($url, $payload);

            if ($response->failed()) {
                Log::error('Gemini API request failed', [
                    'status' => $response->status(),
                    'error' => 'Provider request failed'
                ]);
                return __('app.dashboard.no_data') . ' (API Error: ' . $response->status() . ')';
            }

            $result = $response->json();
            $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (empty($text)) {
                Log::error('Gemini API returned an empty or invalid response structure', []);
                return __('app.dashboard.no_data');
            }

            return $text;

        } catch (\Exception $e) {
            Log::error('Exception triggered during Gemini API call', [
                'type' => get_class($e)
            ]);
            return __('app.dashboard.no_data') . ' (Exception occurred)';
        }
    }

    /**
     * Localized fallback message when Gemini API Key is missing.
     */
    protected function getFallbackMessage(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'id') {
            return "### 🤖 Copilot AI Siap Membantu!\n\nAPI Key Gemini belum dikonfigurasi di file `.env` Anda (`GEMINI_API_KEY`). Untuk mengaktifkan analisis data sensor cerdas dan tanya jawab SOP, silakan tambahkan kunci API valid Anda ke file `.env`:\n\n```env\nGEMINI_API_KEY=your_gemini_api_key_here\n```";
        } elseif ($locale === 'ja') {
            return "### 🤖 AIコパイロットが待機中！\n\nGemini APIキーが `.env` ファイルに設定されていません (`GEMINI_API_KEY`)。高度な生体電位センサーデータの分析やSOP手順書のQ&A機能を有効にするには、有効なAPIキーを設定してください：\n\n```env\nGEMINI_API_KEY=your_gemini_api_key_here\n```";
        }
        return "### 🤖 AI Copilot is Ready!\n\nThe Gemini API Key is currently not configured in your `.env` file (`GEMINI_API_KEY`). To enable intelligent sensor logs analysis, biological pattern reasoning, and SOP Q&A guidelines, please define a valid API key in your environment:\n\n```env\nGEMINI_API_KEY=your_gemini_api_key_here\n```";
    }
}
