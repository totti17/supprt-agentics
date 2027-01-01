<?php

namespace App\Services;

use App\Services\Ai\ChagptLLM;
use App\Tools\AutoApprove;
use App\Tools\CreateTicket;
use App\Tools\GetOrderStatus;
use App\Tools\SearchKnowledgeBase;

class CustomerSupportServices
{
    public function respond(string $question): string
    {
        return $this->respondWithTrace($question)['answer'];
    }

    /**
     * Respond using ChatGPT with token management.
     */
    public function respondWithTokenManagement(string $question, string $apiKey = '', float $budget = 5.0): string
    {
        return $this->respondWithTrace($question, $apiKey, $budget)['answer'];
    }

    /**
     * Run the agent and return both the final answer and Think/Act/Observe trace.
     *
     * @return array{answer: string, steps: array<int, array{step: int, phase: string, tool: ?string, summary: string}>}
     */
    public function respondWithTrace(string $question, string $apiKey = '', float $budget = 5.0): array
    {
        $tools = [
            'getOrderStatus' => new GetOrderStatus(),
            'createTicket' => new CreateTicket(),
            'searchKnowledgeBase' => new SearchKnowledgeBase(),
        ];
        $approve = new AutoApprove();

        if (! empty($apiKey)) {
            $tokenManager = new TokenManager($budget, 'gpt-3.5-turbo');
            $llm = new ChagptLLM($apiKey, $tokenManager);
            $agent = new ChatGPTAgent($llm, $tools, $approve, $tokenManager);
        } else {
            $llm = new ChagptLLM();
            $agent = new Agent($llm, $tools, $approve);
        }

        $answer = $agent->run($question);

        return [
            'answer' => $answer,
            'steps' => $agent->getTrace(),
        ];
    }

    /**
     * @return array<int, array{name: string, label: string, description: string}>
     */
    public function getAvailableTools(): array
    {
        return [
            [
                'name' => 'getOrderStatus',
                'label' => 'فحص حالة الطلب',
                'description' => 'الاستعلام عن الطلبات من جدول orders',
            ],
            [
                'name' => 'createTicket',
                'label' => 'إنشاء تذكرة دعم',
                'description' => 'فتح تذكرة متابعة في جدول tickets',
            ],
            [
                'name' => 'searchKnowledgeBase',
                'label' => 'البحث في قاعدة المعرفة',
                'description' => 'البحث عن السياسات والإجابات في knowledge_bases',
            ],
        ];
    }
}
