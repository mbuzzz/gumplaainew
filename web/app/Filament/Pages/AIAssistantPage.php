<?php

namespace App\Filament\Pages;

use App\Models\AIConversation;
use App\Models\SystemSetting;
use App\Services\AI\AIAssistantService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Log;

class AIAssistantPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon  = Heroicon::OutlinedSparkles;
    protected static string|\UnitEnum|null   $navigationGroup = 'Manajemen Sistem';
    protected static ?string $navigationLabel = 'AI Assistant';
    protected static ?string $title           = 'AI Kurikulum Assistant';
    protected static ?int    $navigationSort  = 99;
    protected string $view = 'filament.pages.ai-assistant-page';

    public static function canAccess(): bool
    {
        $service = app(AIAssistantService::class);
        if (!$service->isEnabled()) return false;

        $allowedRoles = SystemSetting::where('key', 'ai_allowed_roles')->value('value');
        $roles = $allowedRoles ? json_decode($allowedRoles, true) : ['Super Admin'];

        return auth()->user()->hasAnyRole($roles);
    }

    // ── State ─────────────────────────────────────────────────────
    public string  $message         = '';
    public array   $chatHistory     = [];
    public bool    $isLoading       = false;
    public ?int    $conversationId  = null;

    // Quick prompts sesuai konteks sekolah
    public array $quickPrompts = [
        'Jelaskan komponen penilaian yang aktif saat ini',
        'Berikan saran bobot ideal untuk komponen penilaian Kurikulum Merdeka',
        'Ringkasan kurikulum aktif dalam format yang mudah dipahami guru',
        'Apa yang perlu dipersiapkan untuk pergantian tahun ajaran?',
        'Analisis potensi konflik jadwal yang perlu diperhatikan',
    ];

    // ── Computed ──────────────────────────────────────────────────
    public function getAiInfoProperty(): array
    {
        $service = app(AIAssistantService::class);
        return [
            'provider' => $service->getActiveProvider(),
            'model'    => $service->getActiveModel(),
            'enabled'  => $service->isEnabled(),
        ];
    }

    // ── Lifecycle ─────────────────────────────────────────────────
    public function mount(): void
    {
        // Start a new conversation
        $service = app(AIAssistantService::class);
        $conversation = $service->startConversation(auth()->user());
        $this->conversationId = $conversation->id;
        $this->chatHistory = [];
    }

    // ── Actions ───────────────────────────────────────────────────
    public function sendMessage(): void
    {
        $message = trim($this->message);
        if (!$message) return;

        // Add user message to UI immediately
        $this->chatHistory[] = [
            'role'    => 'user',
            'content' => $message,
            'time'    => now()->format('H:i'),
        ];
        $this->message = '';
        $this->isLoading = true;

        $this->dispatch('message-sent');
    }

    /**
     * Called after UI update — actual AI call happens here
     * (separated so UI updates first before blocking call).
     */
    public function processAI(): void
    {
        if (!$this->isLoading) return;

        $lastUserMessage = collect($this->chatHistory)
            ->where('role', 'user')
            ->last()['content'] ?? '';

        if (!$lastUserMessage) {
            $this->isLoading = false;
            return;
        }

        try {
            $service      = app(AIAssistantService::class);
            $conversation = AIConversation::find($this->conversationId);

            $result = $service->chat($lastUserMessage, $conversation, auth()->user());

            if (isset($result['error'])) {
                $this->chatHistory[] = [
                    'role'    => 'error',
                    'content' => $result['error'],
                    'time'    => now()->format('H:i'),
                ];
            } else {
                $this->chatHistory[] = [
                    'role'         => 'assistant',
                    'content'      => $result['reply'],
                    'time'         => now()->format('H:i'),
                    'tokens'       => ($result['input_tokens'] ?? 0) + ($result['output_tokens'] ?? 0),
                    'model'        => $result['model'] ?? '',
                ];
            }
        } catch (\Throwable $e) {
            Log::error('AIAssistantPage error: ' . $e->getMessage());
            $this->chatHistory[] = [
                'role'    => 'error',
                'content' => 'Terjadi kesalahan. Silakan coba lagi.',
                'time'    => now()->format('H:i'),
            ];
        } finally {
            $this->isLoading = false;
        }
    }

    public function useQuickPrompt(string $prompt): void
    {
        $this->message = $prompt;
    }

    public function clearChat(): void
    {
        // Archive old conversation, start new one
        if ($this->conversationId) {
            AIConversation::find($this->conversationId)?->update([
                'title' => collect($this->chatHistory)->where('role', 'user')->first()['content'] ?? 'Percakapan',
            ]);
        }

        $service = app(AIAssistantService::class);
        $conversation = $service->startConversation(auth()->user());
        $this->conversationId = $conversation->id;
        $this->chatHistory = [];
        $this->message = '';
    }
}
