<?php

function posted_value(string $name, string $default = ''): string
{
    $value = $_POST[$name] ?? $default;

    return is_string($value) ? trim($value) : $default;
}

function query_value(string $name, string $default = '*'): string
{
    $value = $_GET[$name] ?? $default;

    return is_string($value) ? trim($value) : $default;
}

function valid_id(string $value): bool
{
    return ctype_digit($value) && (int) $value > 0;
}

function valid_date(string $value): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return false;
    }

    [$year, $month, $day] = array_map('intval', explode('-', $value));

    return checkdate($month, $day, $year);
}
