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