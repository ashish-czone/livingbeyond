<?php

    namespace Beyond\Documents\Models;

    use Czone\Core\Media\Models\Media;
    use Illuminate\Database\Eloquent\Model;

    class Document extends Model
    {
        const PERMISSION_CAN_VIEW_DOCUMENTS   = 'documents.can_view_documents';
        const PERMISSION_CAN_ADD_DOCUMENTS    = 'documents.can_add_documents';
        const PERMISSION_CAN_EDIT_DOCUMENTS   = 'documents.can_edit_documents';
        const PERMISSION_CAN_DELETE_DOCUMENTS = 'documents.can_delete_documents';
        const PERMISSION_CAN_SHARE_DOCUMENTS    =   'documents.can_share_documents';

        protected $perPage = 15;

        protected $primaryKey = 'document_id';

        protected $fillable = [ 'investment_id',
                                'type',
                                'title',
                                'owner_id',
                                'epilogue',
                                'created_by',
                                'updated_by'];

        public function media(){
            return $this->hasOne(Media::class, 'uploadable_id')
                ->where('uploadable_type', self::class);
        }
    }