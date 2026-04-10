<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIConversation extends Model
{
    use HasFactory;

    protected $table = 'ai_conversations';

    protected $fillable = [
        'user_id', 'title', 'provider', 'model', 'messages', 'token_count',
    ];

    protected function casts(): array
    {
        return ['messages' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Append a message to the conversation history.
     */
    public function appendMessage(string $role, string $content): void
    {
        $messages = $this->messages ?? [];
        $messages[] = [
            'role'       => $role,
            'content'    => $content,
            'created_at' => now()->toISOString(),
        ];
        $this->update(['messages' => $messages]);
    }

    /**
     * Get messages formatted for Prism (role + content only).
     */
    public function toPrismHistory(): array
    {
        return collect($this->messages ?? [])
            ->map(fn ($m) => ['role' => $m['role'], 'content' => $m['content']])
            ->toArray();
    }
}
