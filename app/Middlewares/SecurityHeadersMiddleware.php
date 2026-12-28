<?php

namespace App\Middlewares;

use JiJiHoHoCoCo\IchiRoute\Middleware\MainMiddleware;

class SecurityHeadersMiddleware extends MainMiddleware
{
    public function handle()
    {
        securityHeaders();
        return $this->next();
    }
}
