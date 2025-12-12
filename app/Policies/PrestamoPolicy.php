<?php

namespace App\Policies;

use App\Models\Prestamo;
use App\Models\User;

class PrestamoPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO', 'ESTUDIANTE']);
    }

    public function view(User $user, Prestamo $prestamo): bool
    {
        if (in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO'])) {
            return true;
        }
        
        return $user->id === $prestamo->user_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO']);
    }

    public function update(User $user, Prestamo $prestamo): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO']);
    }

    public function delete(User $user, Prestamo $prestamo): bool
    {
        return $user->role?->nombre === 'ADMIN';
    }

    public function solicitar(User $user): bool
    {
        return $user->role?->nombre === 'ESTUDIANTE';
    }

    public function aprobar(User $user): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO']);
    }

    public function rechazar(User $user): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO']);
    }
}
