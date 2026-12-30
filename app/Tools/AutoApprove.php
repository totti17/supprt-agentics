<?php
namespace App\Tools;

use App\Contracts\Approve;


/**
 * Auto Approve Callback
 */
class AutoApprove implements Approve{
    public function __invoke(string $_toolName, string $_input): bool {
        return true;
    }
}