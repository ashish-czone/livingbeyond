<?php

    namespace Beyond\Investments\Models;

    use Illuminate\Database\Eloquent\Model;

    class Attachment extends Model
    {
        protected $table = 'investments_attachments';
        protected $primaryKey = 'attachment_id';
        protected $fillable = ['investment_id', 'document_id'];
        public $timestamps = false;
    }