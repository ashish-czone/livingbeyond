<?php
    namespace Beyond\Consultants\Models;

    use Illuminate\Database\Eloquent\Model;

    class Consultant extends Model
    {
        protected $table    =   'consultants';
        protected $primaryKey   =   'consultant_id';
        protected $fillable =   ['user_id', 'service_provider', 'others', 'name', 'designation', 'regulatory_membership_number', 'organisation_name', 'office_address', 'city', 'state', 'pin', 'mobile', 'landline', 'office_email', 'personal_email'];

        protected $perPage = 15;

        const   PERMISSION_CAN_VIEW_CONSULTANTS = 'consultants.can_view_consultant';
        const   PERMISSION_CAN_EDIT_CONSULTANTS = 'consultants.can_edit_consultant';
        const   PERMISSION_CAN_ADD_CONSULTANTS = 'consultants.can_add_consultant';
        const   PERMISSION_CAN_DELETE_CONSULTANTS = 'consultants.can_delete_consultant';
    }