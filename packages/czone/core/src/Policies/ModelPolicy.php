<?php

namespace Czone\Core\Policies;

class ModelPolicy
{

    public function before($user, $ability)
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
    }

}