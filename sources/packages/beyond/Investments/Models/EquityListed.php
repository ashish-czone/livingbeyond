<?php
namespace Beyond\Investments\Models;

use Beyond\Finclosure\Models\FinancialAccount;
use Illuminate\Database\Eloquent\Model;

class EquityListed extends Model
{
    protected $table = 'investments_equity_shares_listed';
    protected $primaryKey = 'share_listed_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'demat_account_number', 'demat_account_number_other', 'share_name', 'number_of_shares_held'];

    public function setDematAccountNumberAttribute($value)
    {
        $this->attributes['demat_account_number'] = trim($value)=="" ? NULL : $value;
    }

    public function financial_account()
    {
        return $this->hasOne(FinancialAccount::class, 'financial_account_id', 'demat_account_number');
    }
}