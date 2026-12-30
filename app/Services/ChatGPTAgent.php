<?php
namespace App\Services;

use App\Contracts\LLM;
use App\Contracts\Approve;
use App\Contracts\Tool;
use App\Tools\Action\FinalAction;
use App\Tools\Action\ToolAction;

/**
 * Smart Agent with ChatGPT Integration and Token Management
 */
class ChatGPTAgent {
    private array $history = [];
    
    public function __construct(
        private LLM $llm,
        private array $tools,
        private Approve $approve,
        private TokenManager $tokenManager,
        private int $maxSteps = 10
    ) {}
    
    public function run(string $goal): string {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "🎯 البداية مع الهدف : {$goal}\n";
        echo "💰 الميزانية: \${$this->tokenManager->getRemainingBudget()}\n";
        echo str_repeat("=", 60) . "\n";
        
        for ($step = 1; $step <= $this->maxSteps; $step++) {
            echo "\n📋 الخطوة {$step}\n";
            
            // Check budget before proceeding
            if ($this->tokenManager->getRemainingBudget() <= 0.01) {
                echo "🚫 لا يوجد رصيد \n";
                break;
            }
            
            // THINK with ChatGPT
            $action = $this->llm->decide($goal, $this->history);
            
            if ($action->type === 'final') {
                echo "\n🏁 " . $action->answer . "\n";
                $this->printSummary();
                return $action->answer;
            }
            
            // ACT
            echo "🔧 التنفيذ: {$action->name}('{$action->input}')\n";
            $result = $this->execute($action->name, $action->input);
            
            // OBSERVE
            echo "📊 النتيجة: " . substr($result, 0, 100) . "\n";
            $this->history[] = $result;
            
            // Small delay to simulate real-time processing
            usleep(500000); // 0.5 seconds
        }
        
        echo "\n⏰ Step limit reached\n";
        $this->printSummary();
        return "Task incomplete after {$this->maxSteps} steps";
    }
    
    private function execute(string $name, string $input): string {
        if (!isset($this->tools[$name])) {
            return "Error: Tool '{$name}' not found";
        }
        
        $tool = $this->tools[$name];
        
        // Model output is untrusted: validate before use
        if (in_array($name, ['getOrderStatus', 'createTicket'], true)) {
            if (!preg_match('/^ORD-\d{1,8}$/', strtoupper(trim($input)))) {
                return "Error: Invalid order ID format. Expected ORD-1001";
            }
        } elseif (trim($input) === '' || mb_strlen($input) > 200) {
            return "Error: Invalid search query.";
        }
        
        if ($tool->needsApproval() && !($this->approve)($name, $input)) {
            return "Error: Action '{$name}' was rejected";
        }
        
        try {
            // Simulate token usage for tool execution
            $toolTokens = strlen($input) * 2;
            $this->tokenManager->recordUsage("tool_{$name}", $toolTokens, 50);
            
            return $tool->run($input);
        } catch (\Exception $e) {
            return "Error executing '{$name}': " . $e->getMessage();
        }
    }
    
    private function printSummary(): void {
        $report = $this->tokenManager->getUsageReport();
        
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "📈 TOKEN USAGE SUMMARY\n";
        echo str_repeat("-", 60) . "\n";
        echo "Total Cost: \${$report['total_cost']}\n";
        echo "Total Tokens: {$report['total_tokens']}\n";
        echo "Remaining Budget: \${$report['remaining_budget']}\n";
        echo "Budget Limit: \${$report['budget_limit']}\n";
        echo "Model: {$report['model']}\n";
        
        echo "\n📝 Usage History:\n";
        foreach ($report['usage_history'] as $usage) {
            echo "- [{$usage['timestamp']}] {$usage['operation']}: ";
            echo "{$usage['input_tokens']} in, {$usage['output_tokens']} out = ";
            echo "\${$usage['cost']}\n";
        }
        echo str_repeat("=", 60) . "\n";
    }
}