<?php

    namespace Beyond\Documents\Models;

    use Illuminate\Database\Eloquent\Model;

    class Document extends Model
    {
        const PERMISSION_CAN_VIEW_DOCUMENTS   = 'documents.can_view_documents';
        const PERMISSION_CAN_ADD_DOCUMENTS    = 'documents.can_add_documents';
        const PERMISSION_CAN_EDIT_DOCUMENTS   = 'documents.can_edit_documents';
        const PERMISSION_CAN_DELETE_DOCUMENTS = 'documents.can_delete_documents';

        protected $primaryKey = 'document_id';

        protected $fillable = ['type',
                                'title',
                                'owner_id',
                                'created_by',
                                'updated_by'];

        protected $appends = ['editUrl',
                                'deleteUrl',
                                'updateUrl',
                                'adminEditUrl',
                                'adminUpdateUrl',
                                'adminDeleteUrl'
                             ];
        //  for frontend

        public function getDeleteUrlAttribute(){
            return route('documents.delete', $this->document_id);
        }

        public function getEditUrlAttribute(){
            return route('documents.edit', $this->document_id);
        }

        public function getUpdateUrlAttribute(){
            return route('documents.update',$this->document_id);
        }

        public function getSaveUrlAttribute(){
            return route('documents.store');
        }

        //  for admin

        public function getAdminDeleteUrlAttribute(){
            return route('admin.documents.destroy', $this->document_id);
        }

        public function getAdminEditUrlAttribute(){
            return route('admin.documents.edit', $this->document_id);
        }

        public function getAdminUpdateUrlAttribute(){
            return route('admin.documents.update',$this->document_id);
        }

        public function getAdminSaveUrlAttribute(){
            return route('admin.documents.store');
        }

    }