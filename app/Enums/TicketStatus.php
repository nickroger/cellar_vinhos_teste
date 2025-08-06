<?php

namespace App\Enums;

enum TicketStatus: string
{
    case o = "Open";
    case i = "In Progress";
    case r = "Resolved";


    public static function fromValue(string $name): string
    {
        foreach (self::cases() as $status) {
            if ($name === $status->name) {
                return $status->value;
            }
        }

        throw new \ValueError("$status is not a valid");
    }
}
