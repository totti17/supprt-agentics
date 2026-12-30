<?php
// Test script for ChatGPT LLM integration with orderAgentic

require_once __DIR__ . '/vendor/autoload.php';

use App\Services\Ai\ChagptLLM;
use App\Services\TokenManager;
use App\Tools\GetOrderStatus;
use App\Tools\CreateTicket;
use App\Tools\AutoApprove;
use App\Services\ChatGPTAgent;

echo "Testing ChatGPT LLM Integration with Token Management\n";
echo "===================================================\n\n";

// Test 1: Basic functionality with demo mode
echo "Test 1: Basic ChatGPT Agent (Demo Mode)\n";
echo "----------------------------------------\n";

$tokenManager = new TokenManager(5.0, 'gpt-3.5-turbo');
$llm = new ChagptLLM('demo', $tokenManager);

$tools = [
    'getOrderStatus' => new GetOrderStatus(),
    'createTicket' => new CreateTicket(),
];
$approve = new AutoApprove();

$agent = new ChatGPTAgent($llm, $tools, $approve, $tokenManager);

$testCases = [
    "Check order ORD-789 and create ticket if late",
    "حالة الطلب ORD-456",
    "Create a ticket for order ORD-123 immediately",
    "إنشاء تذكرة للطلب ORD-999",
];

foreach ($testCases as $i => $goal) {
    echo "\n" . str_repeat("#", 60) . "\n";
    echo "TEST CASE " . ($i + 1) . ": {$goal}\n";
    echo str_repeat("#", 60) . "\n";
    
    $result = $agent->run($goal);
    echo "\nResult: {$result}\n";
    
    if ($i < count($testCases) - 1) {
        echo "\n⏳ Pausing before next test...\n";
        sleep(1);
    }
}

// Test 2: Budget control
echo "\n\nTest 2: Budget Control Simulation\n";
echo "-----------------------------------\n";

$smallBudgetManager = new TokenManager(0.01, 'gpt-3.5-turbo'); // Very small budget
$smallBudgetLLM = new ChagptLLM('demo', $smallBudgetManager);
$smallBudgetAgent = new ChatGPTAgent($smallBudgetLLM, $tools, $approve, $smallBudgetManager);

echo "Testing with very small budget (\$0.01)...\n";
$result = $smallBudgetAgent->run("Check order ORD-100");
echo "Result with small budget: {$result}\n";

// Final budget report
echo "\n" . str_repeat("⭐", 60) . "\n";
echo "FINAL BUDGET REPORT\n";
echo str_repeat("⭐", 60) . "\n";

$finalReport = $tokenManager->getUsageReport();
echo "Total Spent: \${$finalReport['total_cost']}\n";
echo "Total Tokens: {$finalReport['total_tokens']}\n";
echo "Budget Remaining: \${$finalReport['remaining_budget']}\n";
echo "Budget Limit: \${$finalReport['budget_limit']}\n";

echo "\nUsage Efficiency: ";
if ($finalReport['total_cost'] > 0) {
    $efficiency = round(($finalReport['total_tokens'] / ($finalReport['total_cost'] * 1000)) * 100, 2);
    echo "{$efficiency} tokens per dollar\n";
} else {
    echo "No cost incurred\n";
}

echo "\nUsage History:\n";
foreach ($finalReport['usage_history'] as $usage) {
    echo "- [{$usage['timestamp']}] {$usage['operation']}: ";
    echo "{$usage['input_tokens']} in, {$usage['output_tokens']} out = ";
    echo "\${$usage['cost']} ({$usage['model']})\n";
}

echo "\n✅ ChatGPT LLM integration test completed successfully!\n";
echo "To use real OpenAI API:\n";
echo "1. Install: composer require openai-php/client\n";
echo "2. Set your OpenAI API key\n";
echo "3. Call respondWithTokenManagement() with your API key\n";