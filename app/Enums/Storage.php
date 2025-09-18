<?php

namespace App\Enums;

enum Storage: string
{
    case S3 = 's3';
    case CLOUDINARY = 'cloudinary';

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
