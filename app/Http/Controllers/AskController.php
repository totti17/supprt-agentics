<?php

namespace App\Http\Controllers;

use App\Services\CustomerSupportServices;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\BotLog;

class AskController extends Controller
{
    public function __construct(
        private CustomerSupportServices $customerSupportServices
    ) {}

    public function index(Request $request): Response
    {
        return Inertia::render('welcome', [
            'lastQuestion' => $request->session()->get('lastQuestion'),
            'answer' => $request->session()->get('answer'),
            'steps' => $request->session()->get('steps', []),
            'availableTools' => $this->customerSupportServices->getAvailableTools(),
        ]);
    }

    public function ask(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:500'],
        ], [
            'question.required' => 'من فضلك اكتب سؤالك أولاً.',
            'question.string' => 'السؤال يجب أن يكون نصاً.',
            'question.min' => 'السؤال قصير جداً، اكتب حرفين على الأقل.',
            'question.max' => 'السؤال طويل جداً (الحد الأقصى 500 حرف).',
        ]);

        $question = trim($validated['question']);
        $apiKey = (string) env('OPENAI_API_KEY', '');
        $budget = (float) env('OPENAI_BUDGET_LIMIT', 5.0);
        $start = microtime(true);
        $result = $this->customerSupportServices->respondWithTrace($question, $apiKey, $budget);
        $durationMs = (int) round((microtime(true) - $start) * 1000);
        BotLog::create([
            'question' => $question,
            'answer' => $result['answer'],
            'steps' => $result['steps'],
            'response_time_ms' => $durationMs 
        ]);
        return back()->with([
            'lastQuestion' => $question,
            'answer' => $result['answer'],
            'steps' => $result['steps'],
        ]);
    }
}
