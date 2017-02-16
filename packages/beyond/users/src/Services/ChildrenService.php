<?php

namespace Beyond\Users\Services;
use Beyond\Users\Models\Children;

class ChildrenService
{
    public function addChild($data)
    {
        $child = new Children();
        $child->fill($data);
        $child->save();
        return $child;
    }

    public function updateChild($data)
    {
        $child = User::findOrFail($userId)->children()->where('children_id', $data['children_id']);
        $child->fill($data);
        $child->save();
        return $child;
    }

    public function deleteChild($data)
    {
        $child = Children::findOrFail($data['children_id'])
                            ->where('user_id', $data["user_id"]);
        $child->delete();
    }

    public function bulkChildrenDelete(array $data)
    {
        Children::whereIn('children_id',$data)->delete();
    }
}