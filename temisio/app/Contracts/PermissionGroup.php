<?php

namespace App\Contracts;

interface PermissionGroup
{
    /**
     * Retorna todas as permissões do grupo.
     */
    public static function all(): array;
}
