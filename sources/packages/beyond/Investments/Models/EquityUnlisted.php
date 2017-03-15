<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class EquityUnlisted extends Model
{
    protected $table = 'investments_equity_shares_unlisted';
    protected $primaryKey = 'share_unlisted_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'company_name', 'corporate_identification_number', 'number_of_shares_held', 'share_certificate_number'];
}