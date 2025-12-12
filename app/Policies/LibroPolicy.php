<?php

namespace App\Policies;

use App\Models\Libro;
use App\Models\User;

class LibroPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO', 'ESTUDIANTE']);
    }

    public function view(User $user, Libro $libro): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO', 'ESTUDIANTE']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO']);
    }

    public function update(User $user, Libro $libro): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO']);
    }

    public function delete(User $user, Libro $libro): bool
    {
        return in_array($user->role?->nombre, ['ADMIN', 'BIBLIOTECARIO']);
    }
}
