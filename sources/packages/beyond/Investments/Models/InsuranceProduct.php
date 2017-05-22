<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class InsuranceProduct extends Model
{
    protected $table = 'investments_insurance_products';
    protected $primaryKey = 'insurance_product_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'insurance_company_name', 'insured_name', 'policy_name', 'policy_type', 'policy_number', 'policy_commencement_date', 'sum_assured', 'issuing_branch_address', 'city', 'state', 'pin', 'service_provider_personnel', 'agent_name', 'agent_code', 'agent_contact'];

    public function setPolicyCommencementDateAttribute($value)
    {
        $this->attributes['policy_commencement_date'] = trim($value)=="" ? NULL : $value;
    }

    public function setServiceProviderPersonnelAttribute($value)
    {
        dd('need to check');
        $this->attributes['service_provider_personnel'] = $value ? NULL : $value;
    }
}