# ChatGPT LLM Integration for orderAgentic

This integration adds ChatGPT-powered decision making with token cost management to the orderAgentic project.

## What's New

### 1. **TokenManager Class** (`app/Services/TokenManager.php`)
- Tracks token usage and costs in real-time
- Supports multiple OpenAI models (GPT-3.5, GPT-4, GPT-4 Turbo)
- Budget limit enforcement
- Detailed usage history and reporting

### 2. **Enhanced ChatGPT LLM** (`app/Services/Ai/ChagptLLM.php`)
- Simulates ChatGPT reasoning in demo mode
- Supports real OpenAI API calls
- Token usage tracking integrated
- Arabic and English language support
- System prompt optimized for order management

### 3. **ChatGPTAgent** (`app/Services/ChatGPTAgent.php`)
- Advanced agent with token-aware execution
- Budget checking before each step
- Detailed execution logging
- Token usage summary at completion

### 4. **Updated Services**
- `CustomerSupportServices`: Now includes `respondWithTokenManagement()` method
- `Agent`: Enhanced with better logging
- `AskController`: Automatically uses token management if OpenAI API key is configured

## How It Works

### Demo Mode (Default)
When no OpenAI API key is provided, the system runs in demo mode:
- Simulates ChatGPT reasoning logic
- Tracks "simulated" token usage
- Shows budget tracking workflow
- No actual API calls or costs

### Real OpenAI API Mode
When `OPENAI_API_KEY` is configured in `.env`:
1. System makes real API calls to OpenAI
2. Token usage is tracked and cost calculated
3. Budget enforcement prevents overspending
4. Real ChatGPT decision making

## Configuration

### 1. Environment Variables
Add to your `.env` file:
```env
OPENAI_API_KEY=sk-your-openai-api-key-here
OPENAI_BUDGET_LIMIT=5.0  # $5 default budget
OPENAI_MODEL=gpt-3.5-turbo  # gpt-3.5-turbo, gpt-4, or gpt-4-turbo
```

### 2. Install OpenAI PHP Client
```bash
composer require openai-php/client
```

### 3. Cost Models
The system supports three models with their approximate costs:

| Model | Input Cost (per 1K tokens) | Output Cost (per 1K tokens) |
|-------|---------------------------|----------------------------|
| GPT-3.5 Turbo | $0.0005 | $0.0015 |
| GPT-4 | $0.03 | $0.06 |
| GPT-4 Turbo | $0.01 | $0.03 |

## Usage Examples

### Basic Usage
```php
use App\Services\CustomerSupportServices;

$service = new CustomerSupportServices();

// Simple mode (demo)
$result = $service->respond("Check order ORD-123");

// With token management (real API)
$result = $service->respondWithTokenManagement(
    "Check order ORD-123 and create ticket if late",
    "your-api-key",
    5.0  // $5 budget
);
```

### Test Script
Run the test script to see all features:
```bash
php test_chatgpt_agent.php
```

### Web Interface
The web interface automatically uses the appropriate mode based on your `.env` configuration.

## Features

### ✅ Budget Control
- Real-time cost tracking
- Automatic budget enforcement
- Usage history and reporting
- Efficiency metrics

### ✅ Smart Decision Making
- ChatGPT-powered reasoning
- Supports Arabic and English
- Context-aware decisions
- Multiple tool support

### ✅ Safety Features
- Model output validation
- Order ID format checking
- Approval system for sensitive actions
- Budget overflow protection

### ✅ Integration
- Seamless integration with existing Agent system
- Backward compatible
- Automatic fallback to demo mode
- Environment-based configuration

## Testing

The system includes a comprehensive test script (`test_chatgpt_agent.php`) that demonstrates:

1. Multiple test cases in Arabic and English
2. Budget control simulation
3. Token usage reporting
4. Error handling
5. Efficiency calculations

## Files Created/Modified

### New Files:
- `app/Services/TokenManager.php` - Token cost management
- `app/Services/ChatGPTAgent.php` - Enhanced agent with token awareness
- `test_chatgpt_agent.php` - Test script
- `install_openai.bat` - Installation helper
- `CHATGPT_INTEGRATION.md` - This documentation

### Updated Files:
- `app/Services/Ai/ChagptLLM.php` - Enhanced ChatGPT implementation
- `app/Services/Agent.php` - Better logging
- `app/Services/CustomerSupportServices.php` - Added token management method
- `app/Http/Controllers/AskController.php` - Automatic mode selection
- `.env.example` - Added OpenAI configuration
- `composer.json` - (Manual) Add `openai-php/client` if using real API

## Next Steps

1. **Test in Demo Mode**: Run `php test_chatgpt_agent.php` to see the system in action
2. **Configure Real API**: Add your OpenAI API key to `.env` and install the client
3. **Customize Prompts**: Modify the system prompt in `ChagptLLM.php` for your use case
4. **Add More Tools**: Extend the tools array with your custom tools
5. **Set Budget Limits**: Adjust `OPENAI_BUDGET_LIMIT` based on your needs

## Notes

- The system defaults to demo mode for safety
- Budget tracking works in both demo and real modes
- Token estimates are approximate in demo mode
- Real API mode requires valid OpenAI credentials
- All costs are in USD