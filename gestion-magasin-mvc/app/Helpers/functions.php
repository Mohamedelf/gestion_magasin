<?php

declare(strict_types=1);

use App\Helpers\Auth;

function url(string $route = '', array $params = []): string
{
    $base = BASE_URL === '' ? '' : BASE_URL;
    if ($route === '') {
        return ($base === '' ? '' : $base) . '/';
    }

    $query = array_merge(['route' => $route], $params);

    return ($base === '' ? '' : $base) . '/?' . http_build_query($query);
}

function asset(string $path): string
{
    return (BASE_URL === '' ? '' : BASE_URL) . '/' . ltrim($path, '/');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function format_currency(float|int|string $amount): string
{
    return number_format((float) $amount, 2, ',', ' ') . ' DH';
}

function current_user(): ?array
{
    return Auth::user();
}

function is_role(string ...$roles): bool
{
    $user = current_user();

    return $user !== null && in_array($user['role'], $roles, true);
}
