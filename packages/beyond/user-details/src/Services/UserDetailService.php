<?php

namespace Beyond\UserDetails\Services;

use Beyond\UserDetails\Models\Children;
use Beyond\UserDetails\Models\Confidant;
use Beyond\UserDetails\Models\UserDetail;
use Czone\Users\Services\UserService;


class UserDetailService
{
    protected $_userService;

    public function __construct(UserService $userService)
    {
        $this->_userService = $userService;
    }





    public function getUserDetailById($userDetailId)
    {
        $user       = $this->_userService->getUserById($user_id);
        $children   = $this->getChildrenByUserId($user_id);
        $confidants = $this->getConfidantsByUserId($user_id);
        $details    = $this->getDetailsByUserId($user_id);

        return ['user' => $user,
                'children' => $children,
                'confidants' => $confidants,
                'details' => $details
            ];
    }
}