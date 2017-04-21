<?php
    namespace Beyond\Consultants\Requests;

    use Illuminate\Foundation\Http\FormRequest;
    use Illuminate\Http\Request;

    class ConsultantRequest extends FormRequest
    {
        public function rules(Request $request)
        {
            return [
                'service_provider'              =>  'required|string',
                'mobile'                        =>  'required|digits:10',
                'personal_email'                =>  'email',
                'office_email'                  =>  'required|email',
                'others'                        =>  $request['service_provider']=='other' ? "required": "",
                'name'                          =>  'required',
               /* 'designation'                   =>  'string:nullable',
                'regulatory_membership_number'  =>  'string:nullable',
                'organisation_name'             =>  'string:nullable',
                'office_address'                =>  'string:nullable',*/
                'landline'                      =>  'numeric'

            ];
        }

        public function messages()
        {
            return [
                'designation.string'            =>  'Designation must be string.',
                'regulatory_membership_number.string'=>'Regulatory memebership number must be string.',
                'office_address.string'         =>  'Office address must be string.',
                'office_email.required'         =>  'Office email is required.',
                'landline.numeric'              =>  'Landline must be numeric.',
                'service_provider.required'     =>  'Service Provider is required.',
                'service_provider.string'       =>  'Service Provider must be string.',
                'name.required'                 =>  'Name is required.',
                'mobile.required'               =>  'Mobile is required.',
                'mobile.digits'                 =>  'Mobile number must be 10 digits.',
                'personal_email.email'          =>  'Please enter a valid email id.',
                'office_email.email'            =>  'Please enter a valid email id.',
                'others.string'                 =>  'Others must be string.',
                'others.required'               =>  'Others is required.'
            ];
        }

        public function authorize()
        {
            return true;
        }
    }