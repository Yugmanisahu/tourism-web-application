<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_inr(float $amount): string
{
    return '₹' . number_format($amount, 0);
}

function slugify(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? 'destination';
    return trim($slug, '-') ?: 'destination';
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function destination_categories(): array
{
    return ['Nature', 'Heritage', 'Beach', 'Adventure', 'Spiritual', 'Hill Station'];
}

function base_url(string $path = ''): string
{
    $prefix = rtrim((string) (app_config()['base_url'] ?? ''), '/');
    return $prefix . '/' . ltrim($path, '/');
}
