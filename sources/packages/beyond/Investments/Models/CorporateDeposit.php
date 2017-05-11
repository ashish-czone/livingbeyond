<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class CorporateDeposit extends Model
{
    protected $table = 'investments_corporate_deposits';
    protected $primaryKey = 'corporate_deposit_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'corporate_name', 'certificate_number', 'amount', 'holder_name', 'booking_date', 'maturity_date'];

    public function setMaturityDateAttribute($value)
    {
        $this->attributes['maturity_date']  =   trim($value)=="" ? NULL : $value;
    }

    public function setBookingDateAttribute($value)
    {
        $this->attributes['booking_date'] = trim($value)=="" ? NULL : $value;
    }
}