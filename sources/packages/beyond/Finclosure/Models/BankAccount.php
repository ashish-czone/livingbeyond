<?php
namespace Beyond\Finclosure\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $table = 'bank_accounts';
    protected $primaryKey = 'bank_account_id';
    public $timestamps = false;
    protected $fillable = ['financial_account_id', 'name', 'address', 'contact', 'email', 'ifsc', 'account_type'];
}