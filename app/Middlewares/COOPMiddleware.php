<?php

namespace App\Middlewares;

use JiJiHoHoCoCo\IchiRoute\Middleware\MainMiddleware;

class COOPMiddleware extends MainMiddleware
{

	public function handle()
	{
		header(
			'Cross-Origin-Opener-Policy: same-origin'
		);
		return $this->next();
	}
}
