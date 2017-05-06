<?php
    namespace Beyond\Investments\Models;

    use Illuminate\Database\Eloquent\Model;

    class RecurringDeposit extends Model
    {
        protected $table = 'investments_recurring_deposits';
        protected $primaryKey = 'recurring_deposit_id';
        public $timestamps = false;
        public $fillable = ['investment_id', 'bank_name', 'other_bank', 'deposit_number', 'holder_name', 'booking_date', 'maturity_date', 'amount'];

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