<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class NSC extends Model
{
    protected $table = 'investments_national_savings_certificates';
    protected $primaryKey = 'certificate_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'holder_name', 'certificate_number', 'amount', 'date_of_maturity', 'issuing_institution', 'issuing_institution_address', 'city', 'state', 'pin'];

    public function setDateOfMaturityAttribute($value)
    {
        if(trim($value)=="")
        {
            $this->attributes['date_of_maturity']   =   NULL;
        }
    }
}