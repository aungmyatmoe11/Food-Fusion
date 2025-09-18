<?php

namespace App\Enums;

enum ProductType: string
{
    case NORMAL = 'normal';
    case VARIANT = 'variant';

    public static function get(string $key)
    {
        return constant("self::{$key}")->value;
    }

    public static function __callStatic($name, $arguments)
    {
        return constant("self::{$name}")->value;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}