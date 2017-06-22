<?php
    namespace Beyond\Investments\Models;

    use Beyond\Finclosure\Models\BankAccount;
    use Beyond\Finclosure\Models\FinancialAccount;
    use Illuminate\Database\Eloquent\Model;

    class FixedDeposit extends Model
    {
        protected $table = 'investments_fixed_deposits';
        protected $primaryKey = 'fixed_deposit_id';
        public $timestamps = false;
        public $fillable = ['investment_id', 'bank_name', 'other_bank', 'deposit_number', 'holder_name', 'booking_date', 'maturity_date', 'amount'];

        /*protected $casts = [
            'bank_name' => 'integer',
        ];*/

        public function financial_account()
        {
            return $this->belongsTo(FinancialAccount::class, 'bank_name');
            // not in use
        }

        public function bank_account()
        {
            return $this->hasOne(BankAccount::class, 'financial_account_id', 'bank_name');
        }


        public function setMaturityDateAttribute($value)
        {
            $this->attributes['maturity_date']  =   trim($value)=="" ? NULL : $value;
        }

        public function setBookingDateAttribute($value)
        {
            $this->attributes['booking_date'] = trim($value)=="" ? NULL : $value;
        }

        public function setBankNameAttribute($value)
        {
            $this->attributes['bank_name'] = trim($value)=="" ? NULL : $value;
        }

    }