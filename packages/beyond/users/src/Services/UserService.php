<?php

namespace Beyond\Users\Services;

use Beyond\Users\Models\User;
use Beyond\Users\Models\Confidant;
use Beyond\Users\Models\Children;


class UserService extends \Czone\Users\Services\UserService
{

    public function getExtendedInfoById($userId){
        $user = User::with("children")->with('confidants')->findOrFail($userId);
        return $user;
    }

    public function saveUser($data)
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
               $this->addOrUpdateConfidant($confidant);
            }
        }

        // Add Children
        if(!empty($data['children']))
        {
            foreach($data['children'] as $child)
            {
               $this->addOrUpdateChild($child);
            }
        }

        return $user;
    }

    private function addOrUpdateChild($data)
    {
        $child = !isset($data['id']) ? new Children() : Children::findOrFail($data['id']);
        $child->user_id = $data['user_id'];
        $child->child = $data['child'];
        $child->save();
        return $child;
    }

    private function addOrUpdateConfidant(array $data)
    {
        $confidant = !isset($data['id']) ? new Confidant() : Confidant::findOrFail($data['id']);
        $confidant->user_id = $data['user_id'];
        $confidant->name = $data['name'];
        $confidant->email = $data['email'];
        $confidant->address = $data['address'];
        $confidant->phone = $data['phone'];
        $confidant->notify_confidant = $data['notify_confidant'];
        $confidant->save();
        return $confidant;
    }

    public function deleteChild($data)
    {
        $child = Children::findOrFail($data['id']);
        $child->delete();
    }

    public function deleteConfidant($data)
    {
        $confidant = Confidant::findOrFail($data['id']);
        $confidant->delete();
    }
}