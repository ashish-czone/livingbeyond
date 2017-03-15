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
                                'epilouge',
                                'created_by',
                                'updated_by'];
    }