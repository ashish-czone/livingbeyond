<?php
    namespace Beyond\Investments\Models;

    use Illuminate\Database\Eloquent\Model;

    class Investment extends Model
    {
        protected $table = 'investments';
        protected $primaryKey = 'investment_id';
        protected $fillable = ['investment_type', 'notes'];

        public function delete()
        {
            switch($this->investment_type)
            {
                case 'fixed_deposit':
                    $this->fixed_deposit()->delete();
                    $this->mode()->delete();
                    $this->nominees()->delete();
                    break;
                case 'corporate_deposit':
                    $this->corporate_deposit()->delete();
                    $this->certificates()->delete();
                    $this->mode()->delete();
                    $this->nominees()->delete();
                    break;
                case 'bond_debenture':
                    $this->bond_debenture()->delete();
                    $this->certificates()->delete();
                    $this->mode()->delete();
                    $this->nominees();
                    break;
                case 'recurring_deposit':
                    $this->recurring_deposit()->delete();
                    $this->mode()->delete();
                    $this->nominees();
                    break;
                case 'equity_shares_listed':
                    $this->equity_shares_listed()->delete();
                    break;
                case 'equity_shares_unlisted':
                    $this->equity_shares_unlisted()->delete();
                    $this->mode()->delete();
                    break;
                case 'mutual_fund':
                    $this->mutual_fund()->delete();
                    $this->mode()->delete();
                    $this->nominees();
                    break;
                case 'credit_card':
                    $this->credit_card()->delte();
                    break;
                case 'loan_given':
                    $this->loan_given()->delete();
                    break;
                case 'loan_taken':
                    $this->loan_taken()->delete();
                    break;
                case 'insurance_product':
                    $this->insurance_product()->delete();
                    $this->mode()->delete();
                    $this->nominees()->delete();
                    break;
                case 'nsc':
                    $this->nsc()->delete();
                    break;
                case 'nps':
                    $this->nps()->delete();
                    break;
                case 'pf':
                    $this->pf()->delete();
                    break;
                case 'other':
                    $this->other()->delete();
                    break;
            }
            return parent::delete();
        }

        public function nominees()
        {
            return $this->hasMany('Beyond\Investments\Models\Nominee', 'investment_id');
        }

        public function certificates()
        {
            return $this->hasOne('Beyond\Investments\Models\CorporateCertificate', 'investment_id');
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