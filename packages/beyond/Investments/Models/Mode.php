<?php
    namespace Beyond\Investments\Models;

    use Illuminate\Database\Eloquent\Model;

    class Mode extends Model
    {
        protected $table = 'investments_modes';
        protected $primaryKey = 'mode_id';
        public $timestamps = false;
        public $fillable = ['investment_id', 'financial_account', 'consultant', 'stored_other', 'mode_type'];
    }