<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class BondDebenture extends Model
{
    protected $table = 'investments_bond_debentures';
    protected $primaryKey = 'bond_debenture_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'bond_debenture_name', 'certificate_number', 'amount', 'holder_name', 'booking_date', 'maturity_date'];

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