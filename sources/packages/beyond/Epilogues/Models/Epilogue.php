<?php

    namespace Beyond\Epilogues\Models;

    use Illuminate\Database\Eloquent\Model;

    class Epilogue extends Model
    {
        protected $primaryKey   =   'epilogue_id';
        protected $fillable =   ['epilogue_id', 'status', 'user_id', 'code', 'filename', 'path', 'extension'];
    }