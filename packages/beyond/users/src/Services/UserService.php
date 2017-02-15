<?php

namespace Beyond\Users\Services;

use Beyond\Users\Models\User;
use Beyond\Users\Models\Confidant;
use Beyond\Users\Models\Children;
use Beyond\Users\Services\ConfidantService;
use Beyond\Users\Services\ChildrenService;


class UserService extends \Czone\Users\Services\UserService
{
    protected $_confidantService;
    protected $_childrenService;

    public function __construct(ConfidantService $confidantService, ChildrenService $childrenService)
    {
        $this->_confidantService = $confidantService;
        $this->_childrenService = $childrenService;
    }

    public function getExtendedInfoById($userId){
        $user = User::with("children")->with('confidants')->findOrFail($userId);
        return $user;
    }

    public function addPostSubscriptionInfo($data)
    {
        $user = User::findOrFail($data['id']);
        $user->father = $data['father'];
        $user->mother = $data['mother'];
        $user->spouse = $data['spouse'];
        $user->revisit_interval = $data['revisit_interval'];
        $user->deliver_info_post_death = $data['deliver_info_post_death'];
        $user->save();

        // Add Confidants
        if(!empty($data['confidants']))
        {
            foreach($data['confidants'] as $confidant)
            {
               isset($confidant['id']) ? $this->_confidantService->updateConfidant($confidant) : $this->_confidantService->addConfidant($confidant);
            }
        }

        // Add Children
        if(!empty($data['children']))
        {
            foreach($data['children'] as $child)
            {
                isset($child['id']) ? $this->_childrenService->updateChild($child) : $this->_childrenService->addChild($child);
            }
        }

        return $user;
    }

    
}