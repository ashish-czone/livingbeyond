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
            if(trim($value)=="")
            {
                $this->attributes['maturity_date'] = NULL;
            }
        }

        public function setBookingDateAttribute($value)
        {
            if(trim($value)=="")
            {
                $this->attributes['booking_date'] = NULL;
            }
        }
    }