<?php
    namespace Beyond\Finclosure\Models;

    use Illuminate\Database\Eloquent\Model;

    class FinancialAccount extends Model
    {
        protected $table = 'financial_accounts';
        protected $primaryKey = 'financial_account_id';
        public $timestamps = false;
        protected $fillable = ['user_id', 'account_number', 'holder_name', 'type'];
    }