<?php

namespace App\Domain\Chatbot\Models;

use App\Domain\Shared\Support\LocaleRegistry;
use Illuminate\Database\Eloquent\Model;

class ChatbotQaItem extends Model
{
    protected $fillable = [
        'category',
        'keywords_ar',
        'keywords_en',
        'keywords_fr',
        'question_ar',
        'question_en',
        'question_fr',
        'answer_ar',
        'answer_en',
        'answer_fr',
        'action_label_ar',
        'action_label_en',
        'action_label_fr',
        'action_url',
        'sort_order',
        'is_active',
        'hit_count',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'hit_count' => 'integer',
        ];
    }

    public function localizedQuestion(string $locale): string
    {
        $l = LocaleRegistry::normalize($locale);

        return match ($l) {
            'en' => $this->question_en ?: $this->question_ar,
            'fr' => $this->question_fr ?: ($this->question_en ?: $this->question_ar),
            default => $this->question_ar ?: $this->question_en,
        };
    }

    public function localizedAnswer(string $locale): string
    {
        $l = LocaleRegistry::normalize($locale);

        return match ($l) {
            'en' => $this->answer_en ?: $this->answer_ar,
            'fr' => $this->answer_fr ?: ($this->answer_en ?: $this->answer_ar),
            default => $this->answer_ar ?: $this->answer_en,
        };
    }

    public function localizedActionLabel(string $locale): ?string
    {
        $l = LocaleRegistry::normalize($locale);

        $val = match ($l) {
            'en' => $this->action_label_en ?: $this->action_label_ar,
            'fr' => $this->action_label_fr ?: ($this->action_label_en ?: $this->action_label_ar),
            default => $this->action_label_ar ?: $this->action_label_en,
        };

        return $val !== null && trim($val) !== '' ? $val : null;
    }

    public function localizedKeywords(string $locale): string
    {
        $l = LocaleRegistry::normalize($locale);

        return (string) match ($l) {
            'en' => $this->keywords_en ?: '',
            'fr' => $this->keywords_fr ?: '',
            default => $this->keywords_ar ?: '',
        };
    }
}
