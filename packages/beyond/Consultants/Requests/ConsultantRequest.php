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
                'mobile'                        =>  'required|digits:10',
                'personal_email'                =>  'required|email'
            ];
        }

        public function messages()
        {
            return [
                'service_provider.required'     =>  'Service Provider is required',
                'name.required'                 =>  'Name is required',
                'mobile.required'               =>  'Mobile is required',
                'personal_email.required'       =>  'Personal Email is required'
            ];
        }

        public function authorize()
        {
            return true;
        }
    }