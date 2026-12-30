<?php 
namespace App\Services; 

use App\Contracts\LLM; 
use App\Contracts\Action; 
use App\Contracts\Approve; 
use App\Contracts\Tool; 

class Agent {
    public function __construct(
        private LLM $llm,
        private array $tools,
        private Approve $approve,
        private int $maxSteps = 5
    ) {}

    public function run(string $goal): string {
        $history = [];

        $this->log("\n" . str_repeat("=", 60) . "\n");
        $this->log("🎯 Starting Agent with Goal: {$goal}\n");
        $this->log(str_repeat("=", 60) . "\n");
        
        for ($step = 1; $step <= $this->maxSteps; $step++) {
            $this->log("\n📋 Step {$step}\n");
            
            // THINK with ChatGPT
            $action = $this->llm->decide($goal, $history); // think
            
            if ($action->type === 'final') {
                $this->log("\n🏁 " . $action->answer . "\n");
                return $action->answer;
            }

            // ACT
            $this->log("🔧 Executing: {$action->name}('{$action->input}')\n");
            $result = $this->execute($action->name, $action->input); // act
            
            // OBSERVE
            $this->log("📊 Result: " . mb_substr($result, 0, 120) . "\n");
            $history[] = $result; // observe
        }

        return "توقف : تم الوصول الى الحد الأقصى من الخطوات.";
    }

    private function execute(string $name, string $input): string {
        if (!isset($this->tools[$name])) {
            return "خطأ , أداة غير معروفة";
        }

        $tool = $this->tools[$name];
        
        // Model output is untrusted: validate before use
        if (in_array($name, ['getOrderStatus', 'createTicket'], true)) {
            if (!preg_match('/^ORD-\d{1,8}$/', strtoupper(trim($input)))) {
                return "خطأ : رقم الطلب غير صحيح. الصيغة المطلوبة مثل ORD-1001.";
            }
        } elseif (trim($input) === '' || mb_strlen($input) > 200) {
            return "خطأ : نص البحث غير صالح.";
        }

        if ($tool->needsApproval() && !($this->approve)($name, $input)) {
            return "خطأ : تم رفضها من قبل المستخدم";
        }

        return $tool->run($input);
    }

    private function log(string $message): void {
        if (PHP_SAPI === 'cli') {
            echo $message;
        }
    }
}