<?php

namespace Beyond\Users\Services;
use Beyond\Users\Models\Confidant;

class ConfidantService
{
    public function addConfidant(array $data)
    {
        $confidant = new Confidant();
        $confidant->user_id = $data['user_id'];
        $confidant->name = $data['name'];
        $confidant->email = $data['email'];
        $confidant->address = $data['address'];
        $confidant->phone = $data['phone'];
        $confidant->notify_confidant = $data['notify_confidant'];
        $confidant->save();
        return $confidant;
    }

    public function updateConfidant(array $data)
    {
        $confidant = Confidant::findOrFail($data['id']);
        $confidant->user_id = $data['user_id'];
        $confidant->name = $data['name'];
        $confidant->email = $data['email'];
        $confidant->address = $data['address'];
        $confidant->phone = $data['phone'];
        $confidant->notify_confidant = $data['notify_confidant'];
        $confidant->save();
        return $confidant;
    }

    public function deleteConfidant($data)
    {
        $confidant = Confidant::findOrFail($data['id']);
        $confidant->delete();
    }

}

