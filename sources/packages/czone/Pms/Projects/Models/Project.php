<?php

namespace Czone\Pms\Projects\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use DB;

class Project extends \Eloquent
{
    protected $table = 'projects';
    protected $primaryKey = 'project_id';

    const PERMISSION_CAN_VIEW_PROJECTS = 'projects.can_view_project';
    const PERMISSION_CAN_ADD_PROJECTS = 'projects.can_add_project';
    const PERMISSION_CAN_EDIT_PROJECTS = 'projects.can_edit_project';
    const PERMISSION_CAN_DELETE_PROJECTS = 'projects.can_delete_project';

    /**
     * Handling enums
     */
    const STATUS_PROSPECTIVE = 'prospective';
    const STATUS_STARTED = 'started';
    const STATUS_COMPLETED = 'completed';
    const STATUS_ARCHIVED = 'archived';

    protected $fillable = ['title', 'description', 'client_id', 'created_by', 'repository_url', 'status'];

    public $title;
    public $description;
    public $client_id;
    public $created_by;
    public $repository_url;
    public $status;

    public function getStatuses(){
        return [
            self::STATUS_PROSPECTIVE => 'Prospective',
            self::STATUS_STARTED => 'Started',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_ARCHIVED => 'Archived'
        ];
    }

    public function saveRelated(array $modelData, array $relations){
        DB::beginTransaction(); //Start transaction!

        try{
            $this->save($modelData);
            //saving logic here
            foreach ($relations as $relation){
                if(!empty($modelData->{$relation})){
                    $relationType = $this->$relation();
                    if($relationType instanceof HasMany){
                        $parentKeyName = explode('.', $relationType->getQualifiedParentKeyName())[1];
                        $current = $relationType->getRelated()
                            ::where($this->primaryKey, '=', $this->{$this->primaryKey})
                            ->pluck(

                        )->all();
                        $new = [];
                        foreach ($modelData->$relation as $relationData){
                            $new[] = $relationData[$parentKeyName];
                        }
                        $toBeDeleted = array_diff($current, $new);
                        $relationType->getRelated()->destroy($toBeDeleted);
                        /**
                         * @var $relationType HasMany
                         */
                        $relationType->saveMany($modelData->$relation);
                    }else if($relationType instanceof BelongsToMany){
                        /**
                         * @var $relationType BelongsToMany
                         */
                        $relationType->sync($modelData->$relation);
                    }

                }
            }
        }
        catch(\Exception $e)
        {
            //failed logic here
            DB::rollBack();
            throw $e;
        }

        DB::commit();
    }
}