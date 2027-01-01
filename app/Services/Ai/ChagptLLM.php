<?php
namespace App\Services\Ai;

use App\Contracts\LLM;
use App\Contracts\Action;
use App\Tools\Action\FinalAction;
use App\Tools\Action\ToolAction;
use App\Services\TokenManager;

/**
 * ChatGPT LLM with Token Management
 */
class ChagptLLM implements LLM {
    private TokenManager $tokenManager;
    private ?\OpenAI\Client $openaiClient = null;
    private string $apiKey;
    private string $model = 'gpt-3.5-turbo';
    private array $conversationContext = [];
    private string $lastThought = '';
    
    public function __construct(
        string $apiKey = 'demo',
        TokenManager $tokenManager = null,
        string $model = 'gpt-3.5-turbo'
    ) {
        $this->apiKey = $apiKey;
        $this->tokenManager = $tokenManager ?? new TokenManager(5.0, $model);
        $this->model = $model;
        
        if ($this->apiKey !== 'demo' && $this->apiKey !== '') {
            $this->initializeClient();
        }
    }
    
    private function initializeClient(): void {
        // Check if OpenAI package is available
        if (class_exists('\OpenAI\Client')) {
            // In real implementation:
            // $this->openaiClient = \OpenAI::client($this->apiKey);
            echo "🔌 ChatGPT Client Initialized (Model: {$this->model})\n";
        } else {
            echo "ℹ️ OpenAI package not installed. Using demo mode.\n";
            $this->apiKey = 'demo';
        }
    }
    
    public function getLastThought(): string {
        return $this->lastThought;
    }

    public function decide(string $goal, array $history): Action {
        // Prepare the conversation
        $messages = $this->prepareMessages($goal, $history);
        
        // Simulate or call real API
        if ($this->apiKey === 'demo' || $this->apiKey === '') {
            return $this->simulateChatGPT($goal, $history, $messages);
        }
        
        return $this->callChatGPTAPI($messages);
    }
    
    private function prepareMessages(string $goal, array $history): array {
        $messages = [
            [
                'role' => 'system',
                'content' => $this->getSystemPrompt(),
            ],
            [
                'role' => 'user',
                'content' => $this->formatGoalAndHistory($goal, $history),
            ],
        ];
        
        // Add conversation context if available
        if (!empty($this->conversationContext)) {
            array_splice($messages, 1, 0, $this->conversationContext);
        }
        
        return $messages;
    }
    
    private function getSystemPrompt(): string {
        return <<<PROMPT
You are an AI assistant controlling an agent system. Your job is to decide the next action.

Available Tools:
1. getOrderStatus(order_id) - Check order status from database using order_id like ORD-1001 (no approval needed)
2. createTicket(order_id) - Create support ticket for an order (requires approval)
3. searchKnowledgeBase(query) - Search knowledge base articles for policies, shipping, returns, payments, or FAQs (no approval needed)

Decision Rules:
- If goal mentions an order ID (like ORD-1001) or checking an order, use getOrderStatus first
- If order is late AND goal mentions ticket, use createTicket
- If goal asks a general question about policies, shipping, returns, payments, or FAQs, use searchKnowledgeBase
- If task seems complete, return final answer

Respond in JSON format:
{
    "thought": "Your reasoning here",
    "action": {
        "type": "tool|final",
        "name": "tool_name (if type=tool)",
        "input": "input_value (if type=tool)",
        "answer": "final_answer (if type=final)"
    }
}

Important: Always extract order IDs like ORD-123 from the input.
PROMPT;
    }
    
    private function formatGoalAndHistory(string $goal, array $history): string {
        $formatted = "Goal (in Arabic or English): {$goal}\n\n";
        
        if (empty($history)) {
            $formatted .= "History: (empty)\n";
        } else {
            $formatted .= "History:\n";
            foreach ($history as $index => $result) {
                $formatted .= "Step " . ($index + 1) . ": {$result}\n";
            }
        }
        
        $formatted .= "\nWhat should I do next?";
        return $formatted;
    }
    
    private function simulateChatGPT(string $goal, array $history, array $messages): Action {
        $this->log("\n🤖 ChatGPT Simulator Thinking...\n");
        
        // Simulate token usage (estimate)
        $inputTokens = $this->estimateTokens(json_encode($messages));
        $outputTokens = 150; // Estimated response tokens
        
        try {
            $this->tokenManager->recordUsage('decide', $inputTokens, $outputTokens);
        } catch (\Exception $e) {
            $this->log("🚫 " . $e->getMessage() . "\n");
            return new FinalAction("Budget exceeded. Cannot continue.");
        }
        
        // Simulate ChatGPT's reasoning
        $thought = $this->simulateReasoning($goal, $history);
        $this->lastThought = $thought;
        $this->log("💭 Thought: {$thought}\n");
        
        return $this->simulateDecision($goal, $history);
    }
    
    private function simulateReasoning(string $goal, array $history): string {
        $hasOrderId = preg_match('/ORD-\d+/i', $goal) === 1;

        if (empty($history)) {
            if ($hasOrderId && (stripos($goal, 'create ticket') !== false || stripos($goal, 'إنشاء تذكرة') !== false || stripos($goal, 'افتح تذكرة') !== false) && stripos($goal, 'حالة') === false && stripos($goal, 'check') === false) {
                return 'السؤال يطلب إنشاء تذكرة مباشرة ← اختيار أداة createTicket';
            }
            if ($hasOrderId || stripos($goal, 'check order') !== false || stripos($goal, 'حالة الطلب') !== false) {
                return 'السؤال يستعلم عن حالة طلب ← اختيار أداة getOrderStatus';
            }
            return 'السؤال استفسار عام أو عن السياسات ← البحث في قاعدة المعرفة searchKnowledgeBase';
        }
        
        $lastResult = end($history);
        if (str_contains($lastResult, 'LATE') && (stripos($goal, 'ticket') !== false || stripos($goal, 'تذكرة') !== false)) {
            return 'الطلب متأخر والسؤال يطلب تذكرة ← استدعاء أداة createTicket';
        }
        
        return 'تم جمع المعلومات الكافية ← تجهيز الإجابة النهائية';
    }
    
    private function simulateDecision(string $goal, array $history): Action {
        preg_match('/ORD-\d+/i', $goal, $matches);
        $orderId = isset($matches[0]) ? strtoupper($matches[0]) : null;
        
        if (empty($history)) {
            if ($orderId && (stripos($goal, 'create ticket') !== false || stripos($goal, 'إنشاء تذكرة') !== false || stripos($goal, 'افتح تذكرة') !== false) && stripos($goal, 'حالة') === false && stripos($goal, 'check') === false) {
                return new ToolAction('createTicket', $orderId);
            }
            if ($orderId) {
                return new ToolAction('getOrderStatus', $orderId);
            }
            return new ToolAction('searchKnowledgeBase', $goal);
        }
        
        $lastResult = end($history);
        if ($orderId && str_contains($lastResult, 'LATE') && (stripos($goal, 'ticket') !== false || stripos($goal, 'تذكرة') !== false) && count($history) === 1) {
            return new ToolAction('createTicket', $orderId);
        }
        
        return new FinalAction(implode("\n", $history));
    }

    private function log(string $message): void {
        if (PHP_SAPI === 'cli') {
            echo $message;
        }
    }
    
    private function callChatGPTAPI(array $messages): Action {
        // Real implementation would call OpenAI API
        try {
            if (!$this->openaiClient) {
                throw new \Exception("OpenAI client not initialized");
            }
            
            $response = $this->openaiClient->chat()->create([
                'model' => $this->model,
                'messages' => $messages,
                'temperature' => 0.3,
                'max_tokens' => 500,
                'response_format' => ['type' => 'json_object'],
            ]);
            
            $content = $response->choices[0]->message->content;
            $usage = $response->usage;
            
            // Record token usage
            $this->tokenManager->recordUsage(
                'chatgpt_api_call',
                $usage->promptTokens,
                $usage->completionTokens
            );
            
            // Parse JSON response
            $data = json_decode($content, true);
            
            $this->lastThought = $data['thought'] ?? 'تحليل السؤال لتحديد الخطوة التالية';
            $this->log("💭 ChatGPT Thought: {$this->lastThought}\n");
            
            if ($data['action']['type'] === 'final') {
                return new FinalAction($data['action']['answer']);
            }
            
            return new ToolAction(
                $data['action']['name'],
                $data['action']['input']
            );
            
        } catch (\Exception $e) {
            echo "❌ ChatGPT API Error: " . $e->getMessage() . "\n";
            return new FinalAction("Error calling ChatGPT: " . $e->getMessage());
        }
    }
    
    private function estimateTokens(string $text): int {
        // Rough estimation: ~4 characters per token for English
        return (int) ceil(strlen($text) / 4);
    }
    
    private function isResultInvalid(string $result): bool {
        // استخدام LLM حقيقي أو قواعد للتحقق
        return str_contains($result, 'Invalid')
            || str_contains($result, 'Error')
            || empty($result);
    }
}