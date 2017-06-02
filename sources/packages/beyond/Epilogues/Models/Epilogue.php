<?php

    namespace Beyond\Epilogues\Models;

    use Illuminate\Database\Eloquent\Model;

    class Epilogue extends Model
    {
        protected $primaryKey   =   'epilogue_id';
        protected $fillable =   ['epilogue_id', 'processed', 'user_id', 'code', 'filename', 'path', 'extension'];

        const PERMISSION_CAN_REQUEST_EPILOGUE   = 'epilogue.can_request_epilogue';
    }