<?php

    namespace Czone\Documents\Models;

    use Illuminate\Database\Eloquent\Model;
    //use Czone\Users\Models\User;

    class Document extends Model
    {
        protected $primaryKey = 'document_id';

        protected $fillable = ['type','title','created_by','updated_by'];

        protected $appends = ['edit_url', 'delete_url'];

        public function getDeleteUrlAttribute(){
            return route('documents.delete', $this->id);
        }

        public function getEditUrlAttribute(){
            return route('documents.edit', $this->id);
        }

        public function getSaveUrlAttribute(){
            return route('documents.store');
        }
    }