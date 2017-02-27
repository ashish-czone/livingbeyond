<?php
    namespace Beyond\Finclosure\Requests;

    use Illuminate\Foundation\Http\FormRequest;
    use Illuminate\Http\Request;

    class FinclosureRequest extends FormRequest
    {
        public function rules(Request $request)
        {

            switch($request['type'])
            {
                case 'bank_account':
                    return [
                        'name'                           =>  'required|min:3',
                        'address'                        =>  'required|min:5',
                        'contact'                        =>  'required|digits:10',
                        'email'                          =>  'required|email',
                        'account_number'                 =>  'required|min:8|numeric',
                        'holder_name'                    =>  'required|min:3',
                        'account_type'                   =>  'required',
                        'ifsc'                           =>  'required',
                        'joint_account_holders.*.name'   =>  'required',
                        'nominees.*.name'                =>  'required'
                    ];
                break;

                case 'demat_account':
                    return [
                        'depository'                     =>  'required',
                        'depository_participant'         =>  'required',
                        'depository_participant_id'      =>  'required',
                        'account_number'                 =>  'required|min:8|numeric',
                        'holder_name'                    =>  'required|min:3',
                        'joint_account_holders.*.name'   =>  'required',
                        'nominees.*.name'                =>  'required'
                    ];
                break;

                case 'mutual_fund':
                    return [
                        'organisation_name'              =>  'required',
                        'account_number'                 =>  'required|min:8|numeric',
                        'nominees.*.name'                =>  'required'
                    ];
                break;

                case 'locker':
                    return [

                        'address'                        =>  'required|min:5',
                        'bank_locker_agency'             =>  'required',
                        'account_number'                 =>  'required|min:8|numeric',
                        'nominees.*.name'                =>  'required'
                    ];
                break;
            }

        }

        public function messages()
        {
            return [
                'name.required' => 'Bank name is required',
                'address.required'   => 'Address is required',
                'contact.required'   => 'Contact is required',
                'email.required'     =>  'Email is required',
                'account_number.required' => 'Account number is required',
                'holder_name.required'   => 'Holder name is required',
                'bank_locker_agency.required' => 'Bank locker agency is required',
                'nominees.*.name.required'  => 'Nominee name is required',
                'organisation_name.required' => 'Organisation name is required',
                'joint_account_holders.*.name.required' => 'Joint account holder name is required',
                'ifsc.required' => 'Ifsc code is required',
                'account_type.required' => 'Account type is required',
                'depository.required' => 'Depository is required',
                'depository_participant.required' => 'Depository participant is required',
                'depository_participant_id.required' => 'Depository participant id is required'
            ];
        }

        public function authorize()
        {
            return true;
        }
    }