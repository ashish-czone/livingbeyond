<?php

    namespace Czone\Documents\Models;

    use Illuminate\Database\Eloquent\Model;
    use Czone\Users\Models\User;

    class Document extends Model
    {
        protected $primaryKey = 'document_id';
    }