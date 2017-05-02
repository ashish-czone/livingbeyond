<?php
    namespace Beyond\Finclosure\Models;

    use Illuminate\Database\Eloquent\Model;

    class FinancialAccount extends Model
    {
        protected $table = 'financial_accounts';
        protected $primaryKey = 'financial_account_id';
        protected $fillable = ['user_id', 'account_number', 'holder_name', 'type'];

        protected $perPage  =   15;

        const   PERMISSION_CAN_VIEW_FINCOSURES = 'finclosures.can_view_finclosure';
        const   PERMISSION_CAN_EDIT_FINCOSURES = 'finclosures.can_edit_finclosure';
        const   PERMISSION_CAN_ADD_FINCOSURES = 'finclosures.can_add_finclosure';
        const   PERMISSION_CAN_DELETE_FINCOSURES = 'finclosures.can_delete_finclosure';

        public function nominees()
        {
            return $this->hasMany('Beyond\Finclosure\Models\Nominee', 'financial_account_id');
        }

        public function joint_account_holders()
        {
            return $this->hasMany('Beyond\Finclosure\Models\JointAccountHolder', 'financial_account_id');
        }

        public function bank_account()
        {
            return $this->hasMany('Beyond\Finclosure\Models\BankAccount', 'financial_account_id');
        }

        public function demat_account()
        {
            return $this->hasMany('Beyond\Finclosure\Models\DematAccount', 'financial_account_id');
        }

        public function mutual_fund()
        {
            return $this->hasMany('Beyond\Finclosure\Models\MutualFund', 'financial_account_id');
        }

        public function locker()
        {
            return $this->hasMany('Beyond\Finclosure\Models\Locker', 'financial_account_id');
        }


    }