<?php
declare(strict_types=1);

class Router
{
    // Parse the incoming request URI into controller / action / params.
    // Convention: /{controller}/{action}/{id?}/...
    public function parse(string $requestUri): array
    {
        $path = parse_url($requestUri, PHP_URL_PATH) ?? '/';

        // Strip the directory the front controller lives in, so deploying
        // under /WA-2026-Projekt-Kolar/public still routes correctly.
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $scriptDir = rtrim($scriptDir, '/');
        if ($scriptDir !== '' && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir));
        }

        $segments = array_values(array_filter(explode('/', trim($path, '/')), fn($s) => $s !== ''));

        return [
            'controller' => $segments[0] ?? 'home',
            'action'     => $segments[1] ?? 'index',
            'params'     => array_slice($segments, 2),
        ];
    }
}
