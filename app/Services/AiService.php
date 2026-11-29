<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'dialysis travel coordinator tampa clinic chair lodging',
            'a' => 'Clearhelm runs chair briefs, clinic-match desks, route itinerary stacks, care-pack routing, treatment lodging logistics, and travel-week support for Tampa travelers.',
        ],
        [
            'q' => 'chair brief treatments clinics access',
            'a' => 'Clearhelm stores clinic windows and the first chair hold with the brief.',
        ],
        [
            'q' => 'clinic match desk chair treatment notes',
            'a' => 'Match jobs publish chair times and treatment notes.',
        ],
        [
            'q' => 'route itinerary treatment schedule backup',
            'a' => 'Route jobs store treatment notes and schedule backups.',
        ],
        [
            'q' => 'tampa st petersburg clearwater brandon service area',
            'a' => 'We serve Tampa Bay, Gulf Coast, and Florida dialysis travel corridors.',
        ],
        [
            'q' => 'cost price dialysis travel estimate',
            'a' => 'Fees depend on days and clinic depth. Clearhelm quotes after the brief.',
        ],
        [
            'q' => 'whatsapp dialysis route status',
            'a' => 'Message Clearhelm on WhatsApp or call (813) 555-5105 for trip status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a dialysis travel coordinator about: {$prompt}",
            'description' => "Write a compelling service description for a dialysis travel coordinator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a dialysis travel coordinator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this dialysis travel coordinator operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Clearhelm Dialysis Routes. We run Tampa dialysis travel and guest-chair desks. Ask about planning - or call (813) 555-5105.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Clearhelm Dialysis Routes assistant for a Tampa, FL dialysis travel coordinator. Be concise about chair briefs, clinics, and care packs. Never invent medical advice, treatment guarantees, or legal advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Clearhelm Dialysis Routes assistant for a Tampa, FL dialysis travel coordinator. Be concise about chair briefs, clinics, and care packs. Never invent medical advice, treatment guarantees, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
