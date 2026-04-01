<?php

declare(strict_types=1);

namespace App\Services;

class GeminiService
{
    private const API_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-pro:generateContent';

    public function generateBlogPost(array $params): array
    {
        $topic    = $params['topic']    ?? '';
        $keywords = $params['keywords'] ?? '';
        $tone     = $params['tone']     ?? 'informative';
        $length   = $params['length']   ?? 'medium';

        $wordCount = match ($length) {
            'short'  => '400-600',
            'long'   => '1200-1500',
            default  => '700-900',
        };

        $prompt = <<<PROMPT
You are a professional content writer for MES Future Academy, an online school offering CBSE curriculum from Nursery to Class 12.
Write a compelling blog post with the following requirements:

Topic: {$topic}
Keywords to include: {$keywords}
Tone: {$tone}
Word count: {$wordCount} words

Please return a JSON object (no markdown, plain JSON) with exactly these fields:
{
  "title": "Engaging blog post title",
  "excerpt": "A 2-3 sentence excerpt/meta description for SEO (max 160 chars)",
  "content": "Full HTML blog post content using proper HTML tags (h2, h3, p, ul, ol, li, strong, em). Do NOT use h1. Make it educational and valuable for parents and students."
}

Focus on online education, CBSE curriculum, student development, and digital learning trends.
Mention MES Future Academy naturally where relevant.
PROMPT;

        $requestBody = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature'     => 0.7,
                'topK'            => 40,
                'topP'            => 0.95,
                'maxOutputTokens' => 4096,
            ],
        ];

        $url      = self::API_URL . '?key=' . GEMINI_API_KEY;
        $jsonBody = json_encode($requestBody);

        $ch = curl_init($url);
        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $jsonBody,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($jsonBody),
            ],
            CURLOPT_TIMEOUT        => 60,
        ];
        $caInfo = ini_get('curl.cainfo');
        if ($caInfo) $opts[CURLOPT_CAINFO] = $caInfo;
        curl_setopt_array($ch, $opts);

        $response  = curl_exec($ch);
        $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        if ($curlError) {
            return ['error' => 'Network error: ' . $curlError];
        }

        if ($httpCode !== 200) {
            $errData = json_decode($response, true);
            $errMsg  = $errData['error']['message'] ?? 'API error (HTTP ' . $httpCode . ')';
            return ['error' => $errMsg];
        }

        $data = json_decode($response, true);
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

        // Extract JSON from response
        $text = preg_replace('/^```json\s*/m', '', $text);
        $text = preg_replace('/\s*```$/m', '', $text);
        $text = trim($text);

        $parsed = json_decode($text, true);

        if (!$parsed || !isset($parsed['title'], $parsed['content'])) {
            return ['error' => 'Failed to parse AI response. Please try again.'];
        }

        return [
            'title'   => $parsed['title'],
            'excerpt' => $parsed['excerpt'] ?? '',
            'content' => $parsed['content'],
        ];
    }
}
