<?php 
namespace App\Contracts;
  
interface Tool {
    public function getName(): string;
    public function needsApproval(): bool;
    public function run(string $input): string;
}