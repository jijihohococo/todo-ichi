<?php

namespace App\Middlewares;

use JiJiHoHoCoCo\IchiRoute\Middleware\MainMiddleware;

class COOPMiddleware extends MainMiddleware
{
    public function handle()
    {
        coop();
        return $this->next();
    }
}
