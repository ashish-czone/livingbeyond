<?php

namespace Beyond\Users\Services;
use Beyond\Users\Models\Confidant;

class ConfidantService
{
    public function addConfidant(array $data)
    {
        $confidant = new Confidant();
        $confidant->fill($data);
        $confidant->save();
        return $confidant;
    }

    public function updateConfidant(array $data)
    {
        $confidant = Confidant::findOrFail($data['confidant_id']);
        $confidant->fill($data);
        $confidant->save();
        return $confidant;
    }

    public function deleteConfidant($data)
    {
        $confidant = Confidant::findOrFail($data['confidant_id']);
        $confidant->delete();
    }

    public function bulkConfidantDelete(array $data)
    {
        Confidant::whereIn('confidant_id',$data)->delete();
    }

}

