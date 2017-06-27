<?php
    namespace Beyond\Finclosure\Requests;

    use Illuminate\Foundation\Http\FormRequest;
    use Illuminate\Http\Request;

    class FinclosureRequest extends FormRequest
    {

        private $_request;

        public function rules(Request $request)
        {
            $this->_request = $request;
            switch($request->input('type'))
            {
                case 'bank_account':
                    return [
                        'bank_account.name'              =>  'required',
                        'account_number'                 =>  'required',
                        'joint_account_holders.*.name'   =>  'required',
                        'nominees.*.name'                =>  'required'
                    ];
                break;

                case 'demat_account':
                    return [
                        'demat_account.depository'       =>  'required',
                        'demat_account.depository_participant'  =>  'required',
                        'demat_account.depository_participant_id'  =>  'required',
                        'account_number'                 =>  'required',
                        'joint_account_holders.*.name'   =>  'required',
                        'nominees.*.name'                =>  'required'
                    ];
                break;

                case 'mutual_fund':
                    return [
                        'mutual_fund.organisation_name'  =>  'required',
                        'account_number'                 =>  'required',
                        'nominees.*.name'                =>  'required'
                    ];
                break;

                case 'locker':
                    return [
                        'locker.bank_locker_agency'             =>  'required',
                        'account_number'                        =>  'required',
                        'nominees.*.name'                       =>  'required'
                    ];
                break;
            }

        }

        public function messages()
        {
            return [
                'bank_account.name.required' => 'Bank name is required.',
                'bank_account.address.required'   => 'Address is required.',
                'bank_account.contact.required'   => 'Contact is required.',
                'bank_account.email.required'     =>  'Email is required.',
                'account_number.required' => strcmp($this->_request->input('type'),'mutual_fund')==0?'Account/Folio number is required.':'Account/Locker number is required.',
                'account_number.min'    =>  'Account number must be 8 or more character long.',
                'account_number.numeric'    =>  'Account number must be numeric.',
                'holder_name.required'   => 'Holder name is required.',
                'holder_name.min'   => 'Holder name must be 3 or more character long.',
                'locker.bank_locker_agency.required' => 'Name of the Bank/ Vault Agency is required.',
                'nominees.*.name.required'  => 'Nominee name is required.',
                'mutual_fund.organisation_name.required' => 'Organisation name is required.',
                'locker.address.required'   => 'Address is required.',
                'joint_account_holders.*.name.required' => 'Joint account holder name is required.',
                'bank_account.ifsc.required' => 'Ifsc code is required.',
                'bank_account.account_type.required' => 'Account type is required.',
                'demat_account.depository.required' => 'Depository is required.',
                'demat_account.depository_participant.required' => 'Depository participant is required.',
                'demat_account.depository_participant_id.required' => 'Depository participant id is required.'
            ];
        }

        public function authorize()
        {
            return true;
        }
    }