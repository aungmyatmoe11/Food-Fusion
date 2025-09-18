<?php

namespace App\Enums;

enum StatusType: int
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';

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

    // public function label(): string
    // {
    //     return match ($this) {
    //         self::LEVEL_1 => 'Main Category',
    //         self::LEVEL_2 => 'Sub Category',
    //         self::LEVEL_3 => 'Final Category',
    //     };
    // }
}
