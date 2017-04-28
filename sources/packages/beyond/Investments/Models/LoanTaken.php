<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class LoanTaken extends Model
{
    protected $table = 'investments_loans_taken';
    protected $primaryKey = 'loan_taken_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'lender_name', 'amount_due', 'date_of_loan_start', 'rate_of_interest', 'rate_pa_pm', 'interest_calculation_method', 'witness'];

    public function setDateOfLoanStartAttribute($value)
    {
        if(trim($value)=="")
        {
            $this->attributes['date_of_loan_start'] = NULL;
        }
    }
}