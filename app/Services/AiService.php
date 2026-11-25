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
            'q' => 'how long timeline days estate cleanout full home',
            'a' => 'Most Portland-area full-home estate cleanouts take 1–4 crew days depending on volume, stairs, and how many keep/donate decisions remain open. Walkthroughs usually produce a written day estimate before we schedule trucks.',
        ],
        [
            'q' => 'cost price estimate quote cubic yard truck',
            'a' => 'Estate jobs are typically quoted after an on-site walkthrough — volume, stairs, hazardous items, and donation sorting all change the total. Photo quotes can start planning, but final pricing for whole-home clears needs a site visit. Call (503) 555-0172 for a free estimate.',
        ],
        [
            'q' => 'probate trustee attorney executor paperwork documents',
            'a' => 'For probate properties we isolate personal papers and valuables for the estate contact, stage rooms for approval, and can document progress with photos. We do not give legal advice — we clear physical contents on the timeline your trustee or attorney sets.',
        ],
        [
            'q' => 'donation recycle charity auction keep haul sort',
            'a' => 'Oakmere sorts keep, donate, recycle, and haul lanes before loading. Usable furniture and household goods go to donation partners when available; metal and appliances are routed responsibly; the rest is hauled to transfer facilities.',
        ],
        [
            'q' => 'senior downsizing move assisted living smaller home',
            'a' => 'Senior downsizing moves at the family’s pace. We protect floors, help identify what travels to the new home, and sequence rooms so living spaces stay usable until move day across Portland, Beaverton, and Lake Oswego.',
        ],
        [
            'q' => 'what can cannot take hazardous paint chemicals mattress',
            'a' => 'We haul furniture, clothing, kitchenware, yard debris, and most household junk. Wet paint, solvents, and certain chemicals may need special handling or separate drop-off. Tell us during the walkthrough so we plan correctly.',
        ],
        [
            'q' => 'schedule appointment quote contact walkthrough',
            'a' => 'Call or text (503) 555-0172, use the contact form, or WhatsApp us. Walkthroughs for Portland, Beaverton, Lake Oswego, and Willamette Valley cities are usually available within 2–3 business days.',
        ],
        [
            'q' => 'sensitive hoarding soft cleanout privacy discreet',
            'a' => 'Sensitive soft cleanouts use smaller crews, discreet trucks, and one designated contact. We work room by room with a sort-first process so meaningful items are not lost — and we keep judgment out of the driveway.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an estate cleanout company about: {$prompt}",
            'description' => "Write a compelling product/service description for estate cleanout work: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an estate cleanout SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this estate cleanout operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Oakmere Estate Cleanouts. We handle full-home estate clearing, probate cleanouts, and senior downsizing across the Portland metro. Ask about timelines, sorting, donations, pricing, or scheduling—or call (503) 555-0172 for a free walkthrough.';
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
                        'content' => 'You are the Oakmere Estate Cleanouts assistant for a Portland, OR estate cleanout company. Be concise, practical, and focused on full-home clears, probate, downsizing, donation sorting, and scheduling. Never invent illegal claims.',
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
                            ['text' => "You are Oakmere Estate Cleanouts assistant (Portland metro estate cleanouts). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
