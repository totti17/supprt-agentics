<?php

namespace App\Tools;

use App\Contracts\Tool;
use App\Models\KnowledgeBase;
use Illuminate\Database\Eloquent\Builder;

class SearchKnowledgeBase implements Tool
{
    private const STOP_WORDS = [
        'ما', 'هي', 'هو', 'هل', 'في', 'من', 'عن', 'على', 'إلى', 'الى', 'كيف', 'كم', 'أين', 'اين',
        'اريد', 'أريد', 'عايز', 'معرفة', 'معلومة', 'معلومات', 'لو', 'سمحت', 'ممكن', 'ايه', 'إيه',
        'the', 'is', 'are', 'what', 'how', 'can', 'for', 'about', 'and', 'with',
    ];

    public function getName(): string
    {
        return 'searchKnowledgeBase';
    }

    public function needsApproval(): bool
    {
        return false;
    }

    public function run(string $input): string
    {
        $query = trim($input);

        if ($query === '') {
            return 'يرجى تحديد عبارة البحث في قاعدة المعرفة.';
        }

        // First try direct phrase search
        $articles = KnowledgeBase::search($query)->limit(3)->get();

        // Fallback to keyword-based search for natural language questions
        if ($articles->isEmpty()) {
            $terms = $this->extractKeywords($query);

            if (! empty($terms)) {
                $candidates = KnowledgeBase::active()
                    ->where(function (Builder $q) use ($terms) {
                        foreach ($terms as $term) {
                            $q->orWhere('title', 'like', "%{$term}%")
                                ->orWhere('content', 'like', "%{$term}%")
                                ->orWhere('keywords', 'like', "%{$term}%")
                                ->orWhere('category', 'like', "%{$term}%");
                        }
                    })
                    ->get();

                $scored = $candidates->map(function (KnowledgeBase $article) use ($terms) {
                    $haystack = mb_strtolower("{$article->title} {$article->keywords} {$article->content} {$article->category}");
                    $score = 0;
                    foreach ($terms as $term) {
                        if (str_contains($haystack, $term)) {
                            $score++;
                        }
                    }

                    return ['article' => $article, 'score' => $score];
                })->sortByDesc('score')->values();

                $topScore = $scored->first()['score'] ?? 0;
                $articles = $scored
                    ->filter(fn (array $item) => $item['score'] === $topScore)
                    ->take(3)
                    ->pluck('article');
            }
        }

        if ($articles->isEmpty()) {
            return "لم يتم العثور على معلومات مطابقة لـ «{$query}» في قاعدة المعرفة.";
        }

        $formatted = $articles->map(function (KnowledgeBase $article) {
            return "• {$article->title}: {$article->content}";
        })->implode("\n");

        return $formatted;
    }

    /**
     * @return array<int, string>
     */
    private function extractKeywords(string $text): array
    {
        $cleaned = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', mb_strtolower($text));
        $words = preg_split('/\s+/u', trim((string) $cleaned)) ?: [];

        $keywords = [];
        foreach ($words as $word) {
            if (mb_strlen($word) < 3 || in_array($word, self::STOP_WORDS, true)) {
                continue;
            }
            $keywords[] = $word;

            // Strip common Arabic definite article "ال" for better matching
            if (str_starts_with($word, 'ال') && mb_strlen($word) > 4) {
                $keywords[] = mb_substr($word, 2);
            }
        }

        return array_values(array_unique($keywords));
    }
}
