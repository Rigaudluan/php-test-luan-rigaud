<?php
declare(strict_types=1);

const INVOICE_STATUSES = ['draft', 'sent', 'paid', 'cancelled'];

function parse_invoice_id(mixed $raw): ?int
{
    if (is_int($raw)) {
        return $raw > 0 ? $raw : null;
    }
    if (is_string($raw) && ctype_digit($raw)) {
        $id = (int) $raw;
        return $id > 0 ? $id : null;
    }
    return null;
}

function is_valid_status(string $status): bool
{
    return in_array($status, INVOICE_STATUSES, true);
}

function format_money(float $amount): string
{
    return '$' . number_format($amount, 2);
}

function format_date(string $value): string
{
    $dt = date_create($value);
    return $dt ? date_format($dt, 'd/m/Y H:i:s') : $value;
}

// escape before putting anything in HTML
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
