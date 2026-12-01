<?php

namespace App\Support;

class ProductOwnership
{
    public static function allows(int $userId, ?int $ownerId, ?string $role = null): bool
    {
        if ($role === 'admin') {
            return true;
        }

        return $ownerId !== null && $userId === $ownerId;
    }
}
