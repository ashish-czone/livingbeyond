<?php
    namespace Beyond\Investments\Models;

    use Illuminate\Database\Eloquent\Model;

    class Investment extends Model
    {
        protected $table = 'investments';
        protected $primaryKey = 'investment_id';
        protected $fillable = ['investment_type'];
    }