<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class MutualFund extends Model
{
    protected $table = 'investments_mutual_funds';
    protected $primaryKey = 'mutual_fund_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'fund_house_name', 'scheme_name', 'units_held'];
}