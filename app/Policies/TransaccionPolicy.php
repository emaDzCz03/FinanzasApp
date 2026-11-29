<?php

namespace App\Policies;

use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TransaccionPolicy
{
    public function update(User $user, Transaccion $transaccion): bool
{
    return $user->id === $transaccion->user_id;
}

public function delete(User $user, Transaccion $transaccion): bool
{
    return $user->id === $transaccion->user_id;
}
}
