<?php

namespace Beyond\Users\Services;
use Beyond\Users\Models\Children;

class ChildrenService
{
    public function addChild($data)
    {
        $child = new Children();
        $child->user_id = $data['user_id'];
        $child->child = $data['child'];
        $child->save();
        return $child;
    }

    public function updateChild($data)
    {
        $child = Children::findOrFail($data['id']);
        $child->user_id = $data['user_id'];
        $child->child = $data['child'];
        $child->save();
        return $child;
    }

    public function deleteChild($data)
    {
        $child = Children::findOrFail($data['id']);
        $child->delete();
    }
}