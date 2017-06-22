<?php
    namespace Beyond\Investments\Models;

    use Beyond\Documents\Models\Document;
    use Beyond\Finclosure\Models\BankAccount;
    use Illuminate\Database\Eloquent\Model;

    class Investment extends Model
    {
        protected $table = 'investments';
        protected $primaryKey = 'investment_id';
        protected $fillable = ['user_id', 'investment_type', 'notes'];

        protected $perPage  =   15;

        const   PERMISSION_CAN_VIEW_INVESTMENTS = 'investments.can_view_investment';
        const   PERMISSION_CAN_EDIT_INVESTMENTS = 'investments.can_edit_investment';
        const   PERMISSION_CAN_ADD_INVESTMENTS = 'investments.can_add_investment';
        const   PERMISSION_CAN_DELETE_INVESTMENTS = 'investments.can_delete_investment';

        public function documents(){
            return $this->hasMany(Document::class, 'investment_id');
        }

        public function nominees()
        {
            return $this->hasMany('Beyond\Investments\Models\Nominee', 'investment_id');
        }



        public function mode()
        {
            return $this->hasOne('Beyond\Investments\Models\Mode', 'investment_id');
        }

        public function fixed_deposit()
        {
            return $this->hasOne('Beyond\Investments\Models\FixedDeposit', 'investment_id');
        }

        public function corporate_deposit()
        {
            return $this->hasOne('Beyond\Investments\Models\CorporateDeposit', 'investment_id');
        }

        public function bond_debenture()
        {
            return $this->hasOne('Beyond\Investments\Models\BondDebenture', 'investment_id');
        }

        public function recurring_deposit()
        {
            return $this->hasOne('Beyond\Investments\Models\RecurringDeposit', 'investment_id');
        }

        public function equity_shares_listed()
        {
            return $this->hasOne('Beyond\Investments\Models\EquityListed', 'investment_id');
        }

        public function equity_shares_unlisted()
        {
            return $this->hasOne('Beyond\Investments\Models\EquityUnlisted', 'investment_id');
        }

        public function mutual_fund()
        {
            return $this->hasOne('Beyond\Investments\Models\MutualFund', 'investment_id');
        }

        public function credit_card()
        {
            return $this->hasOne('Beyond\Investments\Models\CreditCard', 'investment_id');
        }

        public function loan_given()
        {
            return $this->hasOne('Beyond\Investments\Models\LoanGiven', 'investment_id');
        }

        public function loan_taken()
        {
            return $this->hasOne('Beyond\Investments\Models\LoanTaken', 'investment_id');
        }

        public function insurance_product()
        {
            return $this->hasOne('Beyond\Investments\Models\InsuranceProduct', 'investment_id');
        }

        public function nsc()
        {
            return $this->hasOne('Beyond\Investments\Models\NSC', 'investment_id');
        }

        public function nps()
        {
            return $this->hasOne('Beyond\Investments\Models\NPS', 'investment_id');
        }

        public function pf()
        {
            return $this->hasOne('Beyond\Investments\Models\PF', 'investment_id');
        }

        public function other()
        {
            return $this->hasOne('Beyond\Investments\Models\Other', 'investment_id');
        }

    }