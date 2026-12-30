<?php
namespace App\Services;

/**
 * Token System for Cost Control
 */
class TokenManager {
    private float $totalCost = 0.0;
    private int $totalTokens = 0;
    private array $usageHistory = [];
    private float $budgetLimit = 10.0; // $10 budget default
    private string $model = 'gpt-3.5-turbo';
    
    // Cost per 1K tokens (approximate)
    private const MODEL_COSTS = [
        'gpt-3.5-turbo' => [
            'input' => 0.0005,  // $0.0005 per 1K tokens input
            'output' => 0.0015, // $0.0015 per 1K tokens output
        ],
        'gpt-4' => [
            'input' => 0.03,    // $0.03 per 1K tokens input
            'output' => 0.06,   // $0.06 per 1K tokens output
        ],
        'gpt-4-turbo' => [
            'input' => 0.01,    // $0.01 per 1K tokens input
            'output' => 0.03,   // $0.03 per 1K tokens output
        ],
    ];
    
    public function __construct(float $budgetLimit = 10.0, string $model = 'gpt-3.5-turbo') {
        $this->budgetLimit = $budgetLimit;
        $this->model = $model;
    }
    
    public function calculateCost(int $inputTokens, int $outputTokens): float {
        if (!isset(self::MODEL_COSTS[$this->model])) {
            throw new \InvalidArgumentException("Unknown model: {$this->model}");
        }
        
        $costs = self::MODEL_COSTS[$this->model];
        $inputCost = ($inputTokens / 1000) * $costs['input'];
        $outputCost = ($outputTokens / 1000) * $costs['output'];
        
        return $inputCost + $outputCost;
    }
    
    public function recordUsage(string $operation, int $inputTokens, int $outputTokens): void {
        $cost = $this->calculateCost($inputTokens, $outputTokens);
        
        // Check budget
        if (($this->totalCost + $cost) > $this->budgetLimit) {
            throw new BudgetExceededException(
                "Budget limit reached. Current: \${$this->totalCost}, " .
                "Requested: \${$cost}, Limit: \${$this->budgetLimit}"
            );
        }
        
        $this->totalCost += $cost;
        $this->totalTokens += ($inputTokens + $outputTokens);
        
        $this->usageHistory[] = [
            'timestamp' => date('Y-m-d H:i:s'),
            'operation' => $operation,
            'input_tokens' => $inputTokens,
            'output_tokens' => $outputTokens,
            'cost' => $cost,
            'model' => $this->model,
        ];
        
        if (PHP_SAPI === 'cli') {
            echo "💸 Token Usage: {$inputTokens} in, {$outputTokens} out = \$" . number_format($cost, 6) . "\n";
            echo "📊 Total: \$" . number_format($this->totalCost, 4) . " / \${$this->budgetLimit}\n";
        }
    }
    
    public function getRemainingBudget(): float {
        return $this->budgetLimit - $this->totalCost;
    }
    
    public function getUsageReport(): array {
        return [
            'total_cost' => $this->totalCost,
            'total_tokens' => $this->totalTokens,
            'remaining_budget' => $this->getRemainingBudget(),
            'usage_history' => $this->usageHistory,
            'budget_limit' => $this->budgetLimit,
            'model' => $this->model,
        ];
    }
}

class BudgetExceededException extends \Exception {}