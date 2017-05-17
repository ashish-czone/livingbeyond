<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class NPS extends Model
{
    protected $table = 'investments_national_pension_scheme';
    protected $primaryKey = 'pension_scheme_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'holder_name', 'permanent_retirement_account_number', 'pension_fund_manager', 'accumulated_balance', 'as_on_date'];

    public function setAsOnDateAttribute($value)
    {
        $this->attributes['as_on_date'] =   trim($value)==""?NULL:$value;
    }
}