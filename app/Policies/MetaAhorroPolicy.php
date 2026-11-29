<?php

namespace App\Policies;

use App\Models\MetaAhorro;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MetaAhorroPolicy
{
    public function view(User $user, MetaAhorro $meta): bool
{
    return $user->id === $meta->user_id;
}

public function update(User $user, MetaAhorro $meta): bool
{
    return $user->id === $meta->user_id;
}

public function delete(User $user, MetaAhorro $meta): bool
{
      return $user->id === $meta->user_id;
}}
