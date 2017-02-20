<?php

namespace Beyond\Users\Services;

use Beyond\Users\Models\User;
use Beyond\Users\Models\Confidant;
use Beyond\Users\Models\Children;
use Beyond\Users\Services\ConfidantService;
use Beyond\Users\Services\ChildrenService;


class UserService extends \Czone\Core\Users\Services\UserService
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
        $user->fill($data);
        $user->save();

        $this->_updateChildren($user->id, $data['children'], $data['delete_children']);
        $this->_updateConfidants($user->id, $data['confidants'], $data['delete_confidants']);
        return $user;
    }

    // Add Children, Update, Delete
    private function _updateChildren($userId, $keepChildren, $deleteChildIds){

        if(!empty($keepChildren))
        {
            foreach($keepChildren as $data)
            {
                if(isset($data['children_id'])){
                    $confidant = Children::where('user_id', $userId)
                        ->where('children_id', $data['children_id'])
                        ->firstOrFail();
                    $confidant->update($data);
                }else{
                    // Add Children
                    $this->_childrenService->addChild($data);
                }
            }
        }

        // Delete Children
        if(!empty($deleteChildIds))
        {

            Children::whereIn('children_id', $deleteChildIds)
                        ->where('user_id', $userId)
                        ->delete();
        }

    }
    // Add Confidant
    private function _updateConfidants($userId, $keepConfidants, $deleteConfidantIds){

        if(!empty($keepConfidants))
        {
            foreach($keepConfidants as $data)
            {
                if(isset($data['confidant_id'])){
                    //Update
                    $confidant = Confidant::where('user_id', $userId)
                                    ->where('confidant_id', $data['confidant_id'])
                                    ->firstOrFail();
                    $confidant->update($data);
                }else{
                    // Add
                    $this->_confidantService->addConfidant($data);
                }
            }
        }

        // Delete Confidant
        if(!empty($deleteConfidantIds))
        {

            Confidant::whereIn('confidant_id', $deleteConfidantIds)
                        ->where('user_id', $userId)
                        ->delete();
        }

    }


}