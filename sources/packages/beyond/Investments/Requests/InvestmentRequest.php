<?php
    namespace Beyond\Investments\Requests;

    use Illuminate\Foundation\Http\FormRequest;
    use Illuminate\Http\Request;
    use Request as req;

    class InvestmentRequest extends FormRequest
    {
        public function authorize()
        {
            return true;
        }
    
        public function rules(Request $request)
        {
            switch($request['investment_type']) {
                case 'bond_debenture':
                    return [
                        'bond_debenture.bond_debenture_name'   =>  'required',
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                        // GD Image only supports above file types excluding pdf, other image file extensions may lead to errors
                    ];
                break;

                case 'corporate_deposit':
                    return[
                        'corporate_deposit.corporate_name'  =>  'required',
                        'image.*'   => 'max:2048|mimes:jpeg,jpg,png,gif,pdf',

                    ];
                    break;
                case 'credit_card':
                    return[
                        'credit_card.issuer_bank'   =>  'required',
                        'credit_card.issuer_other_bank' => $request['credit_card.issuer_bank']=='0' ? "required": "",
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                        
                    ];
                    break;
                case 'equity_shares_listed':
                    return[
                        'equity_shares_listed.demat_account_number' =>  'required',
                        'equity_shares_listed.demat_account_number_other' =>  $request['equity_shares_listed.demat_account_number']=='0' ? "required": "",
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf',

                    ];
                    break;
                case 'equity_shares_unlisted':
                    return[
                        'equity_shares_unlisted.company_name'   =>  'required',
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                    ];
                    break;
                case 'fixed_deposit':
                    return[
                        'fixed_deposit.deposit_number'   =>  'required',
                        'fixed_deposit.other_bank'  =>  $request['fixed_deposit.bank_name']=='0'?"required":"",
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                    ];
                    break;
                case 'insurance_product':
                    return[
                        'insurance_product.policy_number'  =>  'required',
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                    ];
                    break;
                case 'loan_given':
                    return[
                        'loan_given.borrower_name'  =>  'required',
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                    ];
                    break;
                case 'loan_taken':
                    return[
                        'loan_taken.lender_name'    =>  'required',
                        'image.*'   => 'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                    ];
                    break;
                case 'mutual_fund':
                    return[
                        'mutual_fund.fund_house_name'   =>  'required',
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                    ];
                    break;
                case 'nps':
                    return[
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                        'nps.permanent_retirement_account_number'   =>  'required',
                    ];
                    break;
                case 'nsc':
                    return[
                        'nsc.certificate_number'   =>  'required',
                        'image.*'   => 'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                    ];
                    break;
                case 'pf':
                    return[
                        'pf.holder_name'    =>  'required',
                        'image.*'   => 'max:2048|mimes:jpeg,jpg,png,gif,pdf',
                    ];
                    break;
                case 'other':
                    return[
                        'other.investor_name'   =>  'required',
                        'image.*'   => 'max:2048|mimes:jpeg,jpg,png,gif,pdf',

                    ];
                    break;
                case 'recurring_deposit':
                    return[
                        //  RECURRING DEPOSIT
                        'recurring_deposit.deposit_number'   =>  'required',
                        'recurring_deposit.other_bank'       =>  $request['recurring_deposit.bank_name']=='0'?"required":"",
                        'image.*'   =>  'max:2048|mimes:jpeg,jpg,png,gif,pdf'
                    ];
                    break;
                default:
                    return ['investment_type'   =>  'required'];
            }

        }

        public function messages()
        {
            return [

                'investment_type.required'  => 'Finance type is required.',

                'image.*.max'   =>  'File size should not exceed 2MB.',
                'image.*.mimes' =>  'File extension must be jpeg,jpg,png,gif,pdf.',

                'recurring_deposit.bank_name.required'  =>  'Bank name is required.',
                'recurring_deposit.deposit_number.required' =>  'Deposit number is required.',
                'recurring_deposit.other_bank.required' =>  'Other is required.',

                'certificates.amount.numeric' => 'Certificate amount must be numeric.',

                //      BOND AND DEBENTURES
                'bond_debenture.bond_debenture_name.required' => 'Bond/Debenture name is required.',

                //  FIXED DEPOSIT
                'fixed_deposit.deposit_number.required' =>  'Certificate/ Deposit number is required.',
                'fixed_deposit.bank_name.required'  =>  'Please Select Bank.',
                'fixed_deposit.other_bank.required' =>  'Please fill bank name in other.',


                //  CORPORATE DEPOSIT
                'corporate_deposit.corporate_name.required' =>  'Corporate name is required.',

                // CREDIT CARD
                'credit_card.issuer_bank.required'  =>  'Issuer bank is required.',
                'credit_card.issuer_bank.numeric'  =>  'Issuer bank must be selected from list.',
                'credit_card.credit_card_number.required'   =>  'Credit card number is required.',
                'credit_card.issuer_other_bank.required'    =>  'Other is required.',


                // EQUITY SHARES LISTED
                'equity_shares_listed.demat_account_number.required' =>  'Demat account number is required.',
                'equity_shares_listed.number_of_shares_held.required'   =>  'Number of shares held must be numeric.',
                'equity_shares_listed.demat_account_number_other.required'  =>  'Other is required.',

                //  EQUITY SHARES UNLISTED
                'equity_shares_unlisted.company_name.required'  =>  'Company name is required.',
                'equity_shares_unlisted.number_of_shares_held.numeric'  =>  'Numbers of shares held must be numeric.',

                // INSURANCE PRODUCT
                'insurance_product.policy_number.required'  =>  'Policy number is required.',
                'insurance_product.service_provider_personnel.required' =>'Service provider personal is required.',
                'insurance_product.service_provider_personnel.numeric' =>'Service provider personal must be selected from list.',

                // loan given
                'loan_given.borrower_name.required' =>  'Borrower name is required.',
                'loan_given.rate_of_interest.float' =>  'Rate of interest must be a real number.',

                'loan_taken.lender_name.required'   =>  'Lender name is required.',
                'loan_taken.rate_of_interest.float' =>  'Rate of interest must be a real number.',

                'mutual_fund.fund_house_name.required'  =>  'Fund house name is required.',
                'mutual_fund.units_held.numeric'    =>  'Number of units held must be numeric.',

                'nps.permanent_retirement_account_number.required'  =>  'Retirement account number is required.',

                'nsc.certificate_number.required'   =>'Certificate number is required.',

                'pf.holder_name.required'   =>'Holder name is required.',

                'other.investor_name.required'  =>'Invester name is required.',
                'other.document_number.required'    =>  'Document number is required.'
                ];
        }
    }