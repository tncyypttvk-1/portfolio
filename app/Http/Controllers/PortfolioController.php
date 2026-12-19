<?php

namespace App\Http\Controllers;

use App\Support\PortfolioAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /** Home page: the whole portfolio, rendered with Blade from config/portfolio.php. */
    public function home(): View
    {
        return view('home', [
            'p' => config('portfolio'),
            'runtime' => $this->runtime(),
        ]);
    }

    /** GET /api/projects */
    public function projects(): JsonResponse
    {
        $projects = config('portfolio.projects');

        return response()->json([
            'source' => 'laravel',
            'count' => count($projects),
            'projects' => $projects,
        ]);
    }

    /** GET /api/ask?q=...&lang=tr|en */
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'max:200'],
            'lang' => ['nullable', 'in:tr,en'],
        ]);

        $assistant = new PortfolioAssistant(config('portfolio.assistant'));
        $result = $assistant->answer($validated['q'], $validated['lang'] ?? 'tr', $this->runtime());

        return response()->json($result + ['source' => 'laravel']);
    }

    /** GET /api/health */
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'runtime' => 'laravel',
            'laravel' => app()->version(),
            'php' => PHP_VERSION,
            'host' => config('portfolio.host'),
            'time' => now()->toIso8601String(),
        ]);
    }

    /** Texts that say where this copy of the site is running. */
    private function runtime(): array
    {
        $host = config('portfolio.host');
        $laravel = app()->version();
        $php = PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION;

        return [
            'label_tr' => "Laravel {$laravel}, {$host}",
            'label_en' => "Laravel {$laravel}, {$host}",
            'answer_tr' => "Bu sürüm {$host} üzerinde çalışan bir Laravel {$laravel} uygulaması (PHP {$php}). Bu cevabı sunucudaki /api/ask uç noktası üretti.",
            'answer_en' => "This version is a Laravel {$laravel} app running on {$host} (PHP {$php}). The /api/ask endpoint on the server produced this answer.",
        ];
    }
}
