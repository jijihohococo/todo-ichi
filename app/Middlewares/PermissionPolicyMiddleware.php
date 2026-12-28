<?php

namespace App\Middlewares;

use JiJiHoHoCoCo\IchiRoute\Middleware\MainMiddleware;

class PermissionPolicyMiddleware extends MainMiddleware
{
    public function handle()
    {
        permissionPolicy();
        return $this->next();
    }
}
