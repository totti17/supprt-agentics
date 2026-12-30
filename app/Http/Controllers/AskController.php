<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Services\CustomerSupportServices;

class AskController extends Controller
{
    public function __construct(
        private CustomerSupportServices $customerSupportServices
    ){}
    public function index(Request $request): Response
    {
        return Inertia::render('welcome', [
            'lastQuestion' => $request->session()->get('lastQuestion'),
            'answer' => $request->session()->get('answer'),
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
        $answer = $this->generateAnswer($question);

        return back()->with([
            'lastQuestion' => $question,
            'answer' => $answer,
        ]);
    }

    private function generateAnswer(string $question): ?string
    {
        // Use token management version if OpenAI API key is configured
        $apiKey = env('OPENAI_API_KEY', '');
        
        if (!empty($apiKey)) {
            // Use ChatGPT with token management
            $budget = env('OPENAI_BUDGET_LIMIT', 5.0);
            $answers = $this->customerSupportServices->respondWithTokenManagement($question, $apiKey, $budget);
        } else {
            // Use simple version
            $answers = $this->customerSupportServices->respond($question);
        }

        return $answers;
    }
}
