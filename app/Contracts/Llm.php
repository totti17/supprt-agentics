<?php 
namespace App\Contracts; 

use App\Contracts\Action;

interface LLM {
    public function decide(string $goal, array $history): Action;
}