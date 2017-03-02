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
                        'bank_account.name'                           =>  'required|min:3',
                        'bank_account.address'                        =>  'required|min:5',
                        'bank_account.contact'                        =>  'required|digits:10',
                        'bank_account.email'                          =>  'required|email',
                        'account_number'                 =>  'required|min:8|numeric',
                        'holder_name'                    =>  'required|min:3',
                        'bank_account.account_type'                   =>  'required',
                        'bank_account.ifsc'                           =>  'required',
                        'joint_account_holders.*.name'   =>  'required',
                        'nominees.*.name'                =>  'required'
                    ];
                break;

                case 'demat_account':
                    return [
                        'demat_account.depository'                     =>  'required',
                        'demat_account.depository_participant'         =>  'required',
                        'demat_account.depository_participant_id'      =>  'required',
                        'account_number'                 =>  'required|min:8|numeric',
                        'holder_name'                    =>  'required|min:3',
                        'joint_account_holders.*.name'   =>  'required',
                        'nominees.*.name'                =>  'required'
                    ];
                break;

                case 'mutual_fund':
                    return [
                        'mutual_fund.organisation_name'              =>  'required',
                        'account_number'                 =>  'required|min:8|numeric',
                        'nominees.*.name'                =>  'required'
                    ];
                break;

                case 'locker':
                    return [

                        'locker.address'                        =>  'required|min:5',
                        'locker.bank_locker_agency'             =>  'required',
                        'account_number'                        =>  'required|min:8|numeric',
                        'nominees.*.name'                       =>  'required'
                    ];
                break;
            }

        }

        public function messages()
        {
            return [
                'bank_account.name.required' => 'Bank name is required',
                'bank_account.address.required'   => 'Address is required',
                'bank_account.contact.required'   => 'Contact is required',
                'bank_account.email.required'     =>  'Email is required',
                'account_number.required' => 'Account number is required',
                'holder_name.required'   => 'Holder name is required',
                'locker.bank_locker_agency.required' => 'Bank locker agency is required',
                'nominees.*.name.required'  => 'Nominee name is required',
                'mutual_fund.organisation_name.required' => 'Organisation name is required',
                'locker.address.required'   => 'Address is required',
                'joint_account_holders.*.name.required' => 'Joint account holder name is required',
                'bank_account.ifsc.required' => 'Ifsc code is required',
                'bank_account.account_type.required' => 'Account type is required',
                'demat_account.depository.required' => 'Depository is required',
                'demat_account.depository_participant.required' => 'Depository participant is required',
                'demat_account.depository_participant_id.required' => 'Depository participant id is required'
            ];
        }

        public function authorize()
        {
            return true;
        }
    }