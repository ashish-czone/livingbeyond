<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class PF extends Model
{
    protected $table = 'investments_provident_funds';
    protected $primaryKey = 'provident_fund_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'holder_name', 'pf_type', 'pf_membership_number', 'date_of_commencement_of_pf_membership', 'eps_membership_number', 'universal_account_number', 'accumulated_balance', 'as_on_date'];

    public function setDateOfCommencementOfPfMembershipAttribute($value)
    {
        $this->attributes['date_of_commencement_of_pf_membership'] =   trim($value)==""?NULL:$value;
    }

    public function setAsOnDateAttribute($value)epli
    {
        $this->attributes['as_on_date'] =   trim($value)==""?NULL:$value;
    }
}