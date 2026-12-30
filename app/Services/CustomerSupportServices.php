<?php 
namespace App\Services;
use App\Services\Ai\ChagptLLM;
use App\Tools\Action\ToolAction;
use App\Tools\GetOrderStatus;
use App\Tools\CreateTicket;
use App\Tools\SearchKnowledgeBase;
use App\Services\Agent;
use App\Tools\AutoApprove;

class CustomerSupportServices{
    public function respond($question){
        $llm = new ChagptLLM();
        $tools = [
            'getOrderStatus' => new GetOrderStatus(),
            'createTicket' => new CreateTicket(),
            'searchKnowledgeBase' => new SearchKnowledgeBase(),
        ];
        $approve = new AutoApprove();
        $agent = new Agent($llm, $tools, $approve);
        $result = $agent->run($question);
        return $result;
    }
    
    /**
     * Respond using ChatGPT with token management
     */
    public function respondWithTokenManagement($question, $apiKey = '', $budget = 5.0) {
        $tokenManager = new TokenManager($budget, 'gpt-3.5-turbo');
        $llm = new ChagptLLM($apiKey, $tokenManager);
        
        $tools = [
            'getOrderStatus' => new GetOrderStatus(),
            'createTicket' => new CreateTicket(),
            'searchKnowledgeBase' => new SearchKnowledgeBase(),
        ];
        $approve = new AutoApprove();
        
        $agent = new ChatGPTAgent($llm, $tools, $approve, $tokenManager);
        $result = $agent->run($question);
        return $result;
    }
}