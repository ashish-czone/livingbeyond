<?php

namespace Beyond\Users\Services;
use Beyond\Users\Models\Children;

class ChildrenService
{
    public function addOrUpdateChild($data)
    {
        $child = !isset($data['id']) ? new Children() : Children::findOrFail($data['id']);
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