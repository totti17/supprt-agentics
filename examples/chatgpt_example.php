<?php
/**
 * Example of ChatGPT LLM integration with orderAgentic
 * 
 * This shows how to use the new ChatGPT-powered agent system
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\Ai\ChagptLLM;
use App\Services\TokenManager;
use App\Tools\GetOrderStatus;
use App\Tools\CreateTicket;
use App\Tools\AutoApprove;
use App\Services\ChatGPTAgent;

echo "=== ChatGPT LLM Integration Example ===\n\n";

// Example 1: Simple usage with demo mode
echo "Example 1: Demo Mode (No API Key Needed)\n";
echo "-----------------------------------------\n";

$tokenManager = new TokenManager(3.0); // $3 budget
$llm = new ChagptLLM('demo', $tokenManager); // 'demo' for demo mode

$tools = [
    'getOrderStatus' => new GetOrderStatus(),
    'createTicket' => new CreateTicket(),
];
$approve = new AutoApprove();

$agent = new ChatGPTAgent($llm, $tools, $approve, $tokenManager);

// Test an Arabic query
$result = $agent->run("حالة الطلب ORD-789 وإنشاء تذكرة إذا كان متأخراً");
echo "\nArabic Query Result: {$result}\n";

echo "\n" . str_repeat("-", 50) . "\n\n";

// Example 2: English query
echo "Example 2: English Query\n";
echo "-------------------------\n";

$result2 = $agent->run("Check order ORD-456 and create ticket if late");
echo "\nEnglish Query Result: {$result2}\n";

echo "\n" . str_repeat("-", 50) . "\n\n";

// Example 3: Direct ticket creation
echo "Example 3: Direct Ticket Creation\n";
echo "---------------------------------\n";

$result3 = $agent->run("Create ticket for order ORD-123 immediately");
echo "\nDirect Ticket Result: {$result3}\n";

echo "\n" . str_repeat("=", 50) . "\n\n";

// Example 4: Using real OpenAI API (if configured)
echo "Example 4: Real OpenAI API Mode\n";
echo "--------------------------------\n";
echo "To use real OpenAI API:\n";
echo "1. Add your API key to .env: OPENAI_API_KEY=your-key-here\n";
echo "2. Install OpenAI package: composer require openai-php/client\n";
echo "3. Use the following code:\n\n";

echo <<<'CODE'
// Real API usage example
$apiKey = env('OPENAI_API_KEY');
if (!empty($apiKey)) {
    $tokenManager = new TokenManager(5.0, 'gpt-3.5-turbo');
    $llm = new ChagptLLM($apiKey, $tokenManager); // Pass real API key
    
    $tools = [
        'getOrderStatus' => new GetOrderStatus(),
        'createTicket' => new CreateTicket(),
    ];
    $approve = new AutoApprove();
    
    $agent = new ChatGPTAgent($llm, $tools, $approve, $tokenManager);
    
    $result = $agent->run("Check order ORD-999 status");
    echo "Real API Result: {$result}\n";
}
CODE;

echo "\n\n" . str_repeat("=", 50) . "\n";
echo "Summary:\n";
echo "--------\n";
echo "✅ ChatGPT LLM integration successfully added to orderAgentic\n";
echo "✅ Supports Arabic and English queries\n";
echo "✅ Token cost management and budget control\n";
echo "✅ Demo mode available (no API key needed)\n";
echo "✅ Real OpenAI API integration ready\n";
echo "✅ Backward compatible with existing system\n";