<?php

namespace App\Middlewares;

use JiJiHoHoCoCo\IchiRoute\Middleware\MainMiddleware;

class SecurityHeadersMiddleware extends MainMiddleware
{

	public function handle()
	{
		$nonce = base64_encode(random_bytes(16));

        $viteConfig = getViteConfig();

        $vite = $viteConfig['isDevelopment']
            ? " {$viteConfig['viteBaseUrl']} ws://localhost:" . (gete('VITE_PORT') ?: '5173')
            : '';

        $styleSrc = $viteConfig['isDevelopment']
            ? "style-src 'self' 'unsafe-inline'{$vite}"
            : "style-src 'self' 'nonce-{$nonce}'";

		$policy = [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}'{$vite}",
            $styleSrc,
            "img-src 'self' data:",
            "font-src 'self'",
            "connect-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ];

        header(
            'Content-Security-Policy: ' . implode('; ', $policy)
        );

		header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');

		return $this->next();
	}
}
