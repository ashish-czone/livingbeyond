<?php
    namespace Beyond\Consultants\Models;

    use Illuminate\Database\Eloquent\Model;

    class Consultant extends Model
    {
        protected $table    =   'consultants';
        protected $primaryKey   =   'consultant_id';
        protected $fillable =   ['user_id', 'service_provider', 'name', 'designation', 'regulatory_membership_number', 'organisation_name', 'office_address', 'mobile', 'landline', 'office_email', 'personal_email'];

    }