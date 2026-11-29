<?php

namespace App\Policies;

use App\Models\Presupuesto;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PresupuestoPolicy
{
    public function update(User $user, Presupuesto $presupuesto): bool
{
    return $user->id === $presupuesto->user_id;
}

public function delete(User $user, Presupuesto $presupuesto): bool
{
    return $user->id === $presupuesto->user_id;
}
}
