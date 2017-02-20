<?php

namespace Czone\Core\Policies;

class ModelPolicy
{

    public function before($user, $ability)
    {
        if ($user->is_super_admin) {
            return true;
        }
    }

}