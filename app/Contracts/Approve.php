<?php   
namespace App\Contracts; 

interface Approve {
    public function __invoke(string $toolName, string $input): bool;
}