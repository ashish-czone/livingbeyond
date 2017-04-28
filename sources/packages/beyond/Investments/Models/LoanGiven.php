<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class LoanGiven extends Model
{
    protected $table = 'investments_loans_given';
    protected $primaryKey = 'loan_given_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'borrower_name', 'amount_due', 'date_of_giving_loan', 'rate_of_interest', 'rate_pa_pm', 'interest_calculation_method', 'witness'];

    public function setDateOfGivingLoanAttribute($value)
    {
        if(trim($value)=="")
        {
            $this->attributes['date_of_giving_loan'] = NULL;
        }
    }
}