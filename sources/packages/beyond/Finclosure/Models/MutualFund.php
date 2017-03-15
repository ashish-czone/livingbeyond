<?php
namespace Beyond\Finclosure\Models;

use Illuminate\Database\Eloquent\Model;

class MutualFund extends Model
{
    protected $table = 'mutual_funds';
    protected $primaryKey = 'mutual_fund_id';
    public $timestamps = false;
    protected $fillable = ['financial_account_id', 'organisation_name'];
}