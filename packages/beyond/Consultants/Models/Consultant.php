<?php
    namespace Beyond\Consultants\Models;

    use Illuminate\Database\Eloquent\Model;

    class Consultant extends Model
    {
        protected $table    =   'b_section';
        protected $primaryKey   =   'b_section_id';
        protected $fillable =   ['user_id', 'service_provider', 'name', 'designation', 'regulatory_membership_number', 'organisation_name', 'office_address', 'mobile', 'landline', 'office_email', 'personal_email'];

    }