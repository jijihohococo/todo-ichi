<?php

namespace App\Middlewares;

use JiJiHoHoCoCo\IchiRoute\Middleware\MainMiddleware;

class PermissionPolicyMiddleware extends MainMiddleware
{

	public function handle()
	{
		header(
			'Permissions-Policy: ' .
    		'camera=(), ' .
    		'microphone=(), ' .
    		'geolocation=(), ' .
    		'usb=(), ' .
    		'payment=(), ' .
    		'accelerometer=(), ' .
    		'gyroscope=(), ' .
    		'magnetometer=()'
		);
		return $this->next();
	}
}
