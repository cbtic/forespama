<?php

namespace App\Policies;

use App\Domains\Auth\Models\User;
use App\Models\Ubigeo;

/**
 * Autorización del recurso JSON:API api/v1/ubigeos.
 *
 * Laravel JSON:API consulta esta política en cada petición. Los ubigeos son un catálogo de solo
 * lectura: cualquier usuario autenticado puede consultarlos y nadie puede modificarlos por la API.
 */
class UbigeoPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Ubigeo $ubigeo): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Ubigeo $ubigeo): bool
    {
        return false;
    }

    public function delete(User $user, Ubigeo $ubigeo): bool
    {
        return false;
    }
}
