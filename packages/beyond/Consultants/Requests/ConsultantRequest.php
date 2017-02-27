<?php
    namespace Beyond\Consultants\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class ConsultantRequest extends FormRequest
    {
        public function rules()
        {
            return [
                'service_provider'              =>  'required',
                'name'                          =>  'required',
                'designation'                   =>  'required',
                'regulatory_membership_number'  =>  'required',
                'organisation_name'             =>  'required',
                'office_address'                =>  'required',
                'mobile'                        =>  'required|digits:10',
                'landline'                      =>  'digits:10',
                'office_email'                  =>  'email',
                'personal_email'                =>  'email'
            ];
        }

        public function messages()
        {
            return [
                'service_provider.required'     =>  'Service Provider is required',
                'name.required'                 =>  'Name is required',
                'designation.required'          =>  'Designaiton is required',
                'regulatory_membership_number.required' =>  'Regulatory Membership No is required',
                'organisation_name.required'    =>  'Organisation Name is required',
                'office_address.required'       =>  'Office Address is required',
                'mobile.required'               =>  'Mobile is required',
                'personal_email.required'       =>  'Personal Email is required'

            ];
        }

        public function authorize()
        {
            return true;
        }
    }