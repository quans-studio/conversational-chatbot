<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

final class TelegramUserPolicy extends MainPolicy
{
    public function create(Authenticatable $user): bool
    {
        return false;
    }

    public function delete(Authenticatable $user, Model $model): bool
    {
        return $user instanceof User && $user->is_admin;
    }
}
