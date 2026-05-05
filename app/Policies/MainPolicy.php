<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

abstract class MainPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $this->canAccess($user);
    }

    public function view(Authenticatable $user, Model $model): bool
    {
        return $this->canAccess($user);
    }

    public function create(Authenticatable $user): bool
    {
        return $this->canAccess($user);
    }

    public function update(Authenticatable $user, Model $model): bool
    {
        return $this->canAccess($user);
    }

    public function delete(Authenticatable $user, Model $model): bool
    {
        return $this->canAccess($user);
    }

    protected function canAccess(Authenticatable $user, ?array $roles = null): bool
    {
        return $user instanceof User;
    }
}
