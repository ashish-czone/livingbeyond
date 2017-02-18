<?php
    namespace Beyond\Finclosure\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class FinclosureRequest extends FormRequest
    {
        public function rules()
        {
            return [
                'bank_account.name'                           =>  'required|min:3',
                'bank_account.address'                        =>  'required|min:5',
                'bank_account.contact'                        =>  'required|digits:10',
                'bank_account.email'                          =>  'required|email',
                'bank_account.account_number'                 =>  'required|min:8|numeric',
                'bank_account.holder_name'                    =>  'required|min:3',
                'bank_account.account_type'                   =>  'required',
                'bank_account.ifsc'                           =>  'required',
                'bank_account.joint_account_holders.*.name'   =>  'required',
                'bank_account.nominees.*.name'                =>  'required',
            ];

        }

        public function messages()
        {
            return [
            ];
        }

        public function authorize()
        {
            return true;
        }
    }