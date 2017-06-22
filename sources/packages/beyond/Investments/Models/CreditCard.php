<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;
use Beyond\Finclosure\Models\FinancialAccount;

class CreditCard extends Model
{
    protected $table = 'investments_credit_cards';
    protected $primaryKey = 'credit_card_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'issuer_bank', 'issuer_other_bank', 'credit_card_number', 'card_type'];

    public function setIssuerBankAttribute($value)
    {
        $this->attributes['issuer_bank'] = trim($value)=="" ? NULL : $value;
    }

    public function financial_account()
    {
        return $this->hasOne(FinancialAccount::class, 'financial_account_id', 'issuer_bank');
    }
}