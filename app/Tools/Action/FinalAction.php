<?php 
namespace App\Tools\Action;
use App\Contracts\Action; 

final class FinalAction implements Action {
    public string $type = 'final';
    public function __construct(
        public string $answer
    ) {}
}