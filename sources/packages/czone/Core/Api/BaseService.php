<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 3/7/17
 * Time: 6:49 PM
 */

namespace Czone\Core\Api;


class BaseService
{
    /**
     * @var BaseModel
     */
    public $model;

    /**
     * @param array $criteria
     * @return \Eloquent
     */
    public function getList(Criteria $criteria = null): \Eloquent{
        $query = User::select('users.*');

        if($criteria){
            $filters = $criteria->getFilters();
            foreach ($filters as $filter){
                $query::where($filter->getField(), $filter->getValue(), $filter->getConditionType());
            }
            $sortOrders = $criteria->getSortOrders();
            foreach ($sortOrders as $sortOrder){
                $query::orderBy($sortOrder->getField(), $sortOrder->getDirection());
            }
        }


        return $query;
    }

    public function save(array $modelData, array $relations = null){

        if($this->model->getKey()){
            $model = $this->model->findOrFail($this->model->getKey());
        }
        if($relations){
            $model->saveRelated($modelData, $relations);
        }else{
            $model->fill($modelData)->save();
        }

    }




    public function delete(int $projectId){
        $project = Project::findOrFail($projectId);
        $project->delete();
    }
}