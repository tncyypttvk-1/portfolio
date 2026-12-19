<?php

namespace App\Support;

/**
 * Small rule-based assistant for the portfolio.
 *
 * It folds Turkish characters to ASCII, scores every intent by how many of its
 * keywords appear in the question and returns the best answer. The JavaScript
 * fallback in public/assets/app.js and the Cloudflare Worker use the same rules.
 */
class PortfolioAssistant
{
    public function __construct(private array $assistant)
    {
    }

    public static function fold(string $text): string
    {
        $text = str_replace(['İ', 'I'], ['i', 'ı'], $text);
        $text = mb_strtolower($text, 'UTF-8');
        $text = strtr($text, [
            'ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u',
            'â' => 'a', 'î' => 'i', 'û' => 'u', "\u{0307}" => '',
        ]);
        $text = preg_replace('/[^a-z0-9 ]+/', ' ', $text);

        return trim(preg_replace('/\s+/', ' ', $text));
    }

    public static function score(string $question, array $keywords): int
    {
        $q = self::fold($question);
        $tokens = explode(' ', $q);
        $score = 0;

        foreach ($keywords as $raw) {
            $k = self::fold($raw);
            if ($k === '') {
                continue;
            }
            if (str_contains($k, ' ')) {
                $score += str_contains(' '.$q.' ', ' '.$k) ? 1 : 0;
                continue;
            }
            foreach ($tokens as $token) {
                if (strlen($k) <= 3 ? $token === $k : str_starts_with($token, $k)) {
                    $score++;
                    break;
                }
            }
        }

        return $score;
    }

    /**
     * @return array{answer: string, intent: string}
     */
    public function answer(string $question, string $lang, array $runtime): array
    {
        $best = null;
        $bestScore = 0;

        foreach ($this->assistant['intents'] as $intent) {
            $score = self::score($question, $intent['keywords']);
            if ($score > $bestScore) {
                $best = $intent;
                $bestScore = $score;
            }
        }

        if ($best === null) {
            return ['answer' => $this->assistant['fallback'][$lang], 'intent' => 'fallback'];
        }

        $text = strtr($best['answer'][$lang], [
            '{runtime_tr}' => $runtime['answer_tr'],
            '{runtime_en}' => $runtime['answer_en'],
        ]);

        return ['answer' => $text, 'intent' => $best['id']];
    }
}
