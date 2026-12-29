<?php

function request()
{
    $rawInput = file_get_contents('php://input');
    $jsonInput = json_decode($rawInput, true);
    $requestData = (is_array($jsonInput) && !empty($jsonInput)) ? $jsonInput : $_REQUEST;
    return $requestData;
}

function getViteConfig(): array
{
    $isDevelopment = gete('APP_ENV') === 'development';

    $serverUrl = gete('SERVER_URL');
    $vitePort = gete('VITE_PORT');

    $viteBaseUrl = rtrim(
        $serverUrl && $vitePort
            ? "{$serverUrl}:{$vitePort}"
            : 'http://localhost:5173',
        '/'
    );

    return [
        'isDevelopment' => $isDevelopment,
        'viteBaseUrl' => $viteBaseUrl,
    ];
}

function coop()
{
    header(
        'Cross-Origin-Opener-Policy: same-origin'
    );
}

function permissionPolicy()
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
}

function securityHeaders()
{
    $nonce = base64_encode(random_bytes(16));

    $viteConfig = getViteConfig();

    $vite = $viteConfig['isDevelopment']
        ? " {$viteConfig['viteBaseUrl']} ws://localhost:" . (gete('VITE_PORT') ?: '5173')
        : '';

    $styleSrc = $viteConfig['isDevelopment']
        ? "style-src 'self' 'unsafe-inline'{$vite}"
        : "style-src 'self' 'nonce-{$nonce}'";

    $connectSrc = $viteConfig['isDevelopment']
        ? "connect-src 'self' {$viteConfig['viteBaseUrl']} ws://localhost:" . (gete('VITE_PORT') ?: '5173')
        : "connect-src 'self'";

    $policy = [
        "default-src 'self'",
        "script-src 'self' 'nonce-{$nonce}'{$vite}",
        $styleSrc,
        "img-src 'self' data:",
        "font-src 'self'",
        $connectSrc,
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'none'",
    ];

    header('Content-Security-Policy: ' . implode('; ', $policy));

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
