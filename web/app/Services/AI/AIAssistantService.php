<?php

namespace App\Services\AI;

use App\Models\AIConversation;
use App\Models\SystemSetting;
use App\Models\User;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Facades\Prism;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;
use Prism\Prism\ValueObjects\Messages\UserMessage;
use Illuminate\Support\Facades\Log;

/**
 * Unified AI Assistant Service.
 * Provider and model are resolved dynamically from SystemSetting —
 * switch AI provider/model from admin panel without code changes.
 */
class AIAssistantService
{
    /**
     * Available providers — displayed in admin dropdown.
     */
    const PROVIDERS = [
        'openai'     => 'OpenAI (GPT)',
        'anthropic'  => 'Anthropic (Claude)',
        'gemini'     => 'Google Gemini',
        'ollama'     => 'Ollama (Self-hosted)',
        'groq'       => 'Groq',
        'openrouter' => 'OpenRouter',
        'deepseek'   => 'DeepSeek',
        'xai'        => 'xAI (Grok)',
        'mistral'    => 'Mistral',
    ];

    /**
     * Suggested models per provider — used as hints in admin UI.
     */
    const SUGGESTED_MODELS = [
        'openai'     => ['gpt-4o', 'gpt-4.1', 'o3-mini'],
        'anthropic'  => ['claude-opus-4', 'claude-sonnet-4-5', 'claude-haiku-3-5'],
        'gemini'     => ['gemini-2.5-pro', 'gemini-2.0-flash'],
        'ollama'     => ['llama3.2', 'mistral', 'phi4'],
        'groq'       => ['llama-3.3-70b-versatile', 'mixtral-8x7b-32768'],
        'openrouter' => ['openai/gpt-4o', 'anthropic/claude-3-5-sonnet', 'google/gemini-2.5-pro'],
        'deepseek'   => ['deepseek-chat', 'deepseek-reasoner'],
        'xai'        => ['grok-3', 'grok-3-mini'],
        'mistral'    => ['mistral-large-latest', 'mistral-small-latest'],
    ];

    public function __construct(
        private AIContextBuilder        $contextBuilder,
        private AIFeatureContextBuilder $featureContextBuilder,
    ) {}

    /**
     * Send a chat message and return the AI's response.
     *
     * @param  string              $message
     * @param  AIConversation|null $conversation  Persists history
     * @param  User|null           $user          For role-aware context
     * @param  string|null         $feature       One of AIFeatureContextBuilder::FEATURE_*
     * @param  array               $featureData   Feature-specific payload
     */
    public function chat(
        string $message,
        ?AIConversation $conversation = null,
        ?User $user = null,
        ?string $feature = null,
        array $featureData = []
    ): array {
        if (!$this->isEnabled()) {
            return ['error' => 'AI Assistant tidak aktif. Aktifkan di pengaturan sistem.'];
        }

        $provider  = $this->resolveProvider();
        $model     = SystemSetting::where('key', 'ai_model')->value('value') ?? 'gpt-4o';
        $temp      = (float) (SystemSetting::where('key', 'ai_temperature')->value('value') ?? 0.7);
        $maxTokens = (int)  (SystemSetting::where('key', 'ai_max_tokens')->value('value') ?? 2048);

        // Build base system prompt + optional feature-specific context
        $systemPrompt = $this->contextBuilder->build($user);
        if ($feature) {
            $featureCtx = $this->featureContextBuilder->build($feature, $featureData);
            if ($featureCtx) {
                $systemPrompt .= "\n\n---\n\n" . $featureCtx;
            }
        }

        $history = $this->buildPrismHistory($conversation);

        try {
            $response = Prism::text()
                ->using($provider, $model)
                ->withSystemPrompt($systemPrompt)
                ->withMessages([...$history, new UserMessage($message)])
                ->withMaxTokens($maxTokens)
                ->asText();

            $replyText = $response->text;

            // Persist to conversation
            if ($conversation) {
                $conversation->appendMessage('user', $message);
                $conversation->appendMessage('assistant', $replyText);
                $conversation->increment('token_count',
                    ($response->usage?->promptTokens ?? 0) + ($response->usage?->completionTokens ?? 0)
                );

                // Auto-title from first message
                if (!$conversation->title) {
                    $conversation->update(['title' => substr($message, 0, 60)]);
                }
            }

            return [
                'reply'       => $replyText,
                'provider'    => $provider->value ?? $provider,
                'model'       => $model,
                'input_tokens'  => $response->usage?->promptTokens ?? 0,
                'output_tokens' => $response->usage?->completionTokens ?? 0,
            ];
        } catch (\Throwable $e) {
            Log::error('AIAssistantService error: ' . $e->getMessage());
            return ['error' => 'AI tidak dapat merespons: ' . $e->getMessage()];
        }
    }

    /**
     * Start a new conversation for the given user.
     */
    public function startConversation(User $user): AIConversation
    {
        return AIConversation::create([
            'user_id'  => $user->id,
            'provider' => SystemSetting::where('key', 'ai_provider')->value('value') ?? 'openai',
            'model'    => SystemSetting::where('key', 'ai_model')->value('value') ?? 'gpt-4o',
            'messages' => [],
        ]);
    }

    // ── Status helpers ─────────────────────────────────────────────

    public function isEnabled(): bool
    {
        return (bool) SystemSetting::where('key', 'ai_enabled')->value('value');
    }

    public function getActiveProvider(): string
    {
        return SystemSetting::where('key', 'ai_provider')->value('value') ?? 'openai';
    }

    public function getActiveModel(): string
    {
        return SystemSetting::where('key', 'ai_model')->value('value') ?? 'gpt-4o';
    }

    // ── Private helpers ────────────────────────────────────────────

    private function resolveProvider(): Provider|string
    {
        $key = SystemSetting::where('key', 'ai_provider')->value('value') ?? 'openai';

        return match ($key) {
            'openai'     => Provider::OpenAI,
            'anthropic'  => Provider::Anthropic,
            'gemini'     => Provider::Gemini,
            'ollama'     => Provider::Ollama,
            'groq'       => Provider::Groq,
            'openrouter' => Provider::OpenRouter,
            'deepseek'   => Provider::DeepSeek,
            'xai'        => Provider::XAI,
            'mistral'    => Provider::Mistral,
            default      => Provider::OpenAI,
        };
    }

    private function buildPrismHistory(?AIConversation $conversation): array
    {
        if (!$conversation) return [];

        return collect($conversation->messages ?? [])
            ->map(function (array $m) {
                return match ($m['role']) {
                    'user'      => new UserMessage($m['content']),
                    'assistant' => new AssistantMessage($m['content']),
                    default     => null,
                };
            })
            ->filter()
            ->values()
            ->toArray();
    }
}
