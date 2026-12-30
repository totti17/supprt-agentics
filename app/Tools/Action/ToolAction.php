<?php 
namespace App\Tools\Action;
use App\Contracts\Action; 

final class ToolAction implements Action {
    public string $type = 'tool';
    public function __construct(
        public string $name,
        public string $input
    ) {}
}