<?php
    namespace Beyond\Investments\Models;

    use Illuminate\Database\Eloquent\Model;
    use Beyond\Finclosure\Models\FinancialAccount;

    class Mode extends Model
    {
        protected $table = 'investments_modes';
        protected $primaryKey = 'mode_id';
        public $timestamps = false;
        public $fillable = ['investment_id', 'financial_account', 'consultant', 'stored_other', 'mode_type', 'online_account_type', 'physical_account_type'];
        //protected $appends = ['online_account_type', 'model.mode.physical_account_type'];

        /*function getOnlineAccountTypeAttribute()
        {

            if($this->mode_type=='online')
            {
                if($this->financial_account)
                {
                    $financial_account = FinancialAccount::findOrFail($this->financial_account);
                    return $financial_account->type;
                }

            }
            return '';
        }

        function getPhysicalAccountTypeAttribute()
        {
            if($this->mode_type=='physical')
            {
                if($this->financial_account)
                {
                    if($this->financial_account)
                    {
                        return 'financial_account';
                    }elseif ($this->consultant)
                    {
                        return 'consultant';
                    }else{
                       return 'stored_other';
                    }
                }
            }
            return '';
        }*/

    }