<?php
namespace Beyond\Investments\Models;

use Beyond\Consultants\Models\Consultant;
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
        $this->attributes['service_provider_personnel'] = trim($value)=="" ? NULL : $value;
    }

    public function consultant()
    {
        return $this->hasOne(Consultant::class, 'consultant_id', 'service_provider_personnel');
    }
}