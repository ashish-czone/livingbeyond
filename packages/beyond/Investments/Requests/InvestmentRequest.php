<?php
    namespace Beyond\Investments\Requests;

    use Illuminate\Foundation\Http\FormRequest;
    use Illuminate\Http\Request;

    class InvestmentRequest extends FormRequest
    {
        public function authorize()
        {
            return true;
        }

        public function rules()
        {
            return [
                //  NOMINEES
                'nominees.*.name'   =>  'required',

                //   MODES
                'mode.*.mode_type'  =>  'required',
                'mode.*.online_account_type'  =>  'required',
                'mode.*.physical_account_type'  =>  'required',

                //   CERTIFICATES
                'certificates.certificate_number'    =>  'required',
                'certificates.amount'    =>  'required',

                //   BOND AND DEBENTURES
                'bond_debenture.bond_debenture_name'   =>  'required',
                'bond_debenture.holder_name'    =>  'required',
                'bond_debenture.booking_date'    =>  'required',
                'bond_debenture.maturity_date'    =>  'required',

                //  CORPORATE DEPOSIT
                'corporate_deposit.corporate_name'  =>  'required',
                'corporate_deposit.holder_name' =>  'required',
                'corporate_deposit.booking_date'    =>  'required',
                'corporate_deposit.maturity_date'   =>  'required',

                // CREDIT CARD
                'credit_card.issuer_bank'   =>  'required',
                'credit_card.issuer_other_bank' =>  'required',
                'credit_card.credit_card_number'    =>  'required',
                'credit_card.card_type' =>  'required',

                // EQUITY SHARES LISTED
                'equity_shares_listed.demat_account_number' =>  'required',
                'equity_shares_listed.demat_account_number_other' => 'required',
                'equity_shares_listed.share_name'   =>  'required',
                'equity_shares_listed.number_of_shares_held' => 'required',

                // EQUITY SHARES UNLISTED
                'equity_shares_unlisted.company_name'   =>  'required',
                'equity_shares_unlisted.corporate_identification_number'   =>  'required',
                'equity_shares_unlisted.number_of_shares_held'   =>  'required',
                'equity_shares_unlisted.share_certificate_number'   =>  'required',

                //  FIXED DEPOSIT
                'fixed_deposit.bank_name'   =>  'required',
                'fixed_deposit.other_bank'   =>  'required',
                'fixed_deposit.deposit_number'   =>  'required',
                'fixed_deposit.holder_name'   =>  'required',
                'fixed_deposit.booking_date'   =>  'required',
                'fixed_deposit.maturity_date'   =>  'required',
                'fixed_depositamount'   =>  'required',

                //  INSURANCE PRODUCTS
                'insurance_product.insurance_company_name'  =>  'required',
                'insurance_product.insured_name'  =>  'required',
                'insurance_product.policy_type'  =>  'required',
                'insurance_product.policy_number'  =>  'required',
                'insurance_product.policy_commencement_date'  =>  'required',
                'insurance_product.sum_assured'  =>  'required',
                'insurance_product.issuing_branch_address'  =>  'required',
                'insurance_product.service_provider_personnel'  =>  'required',
                'insurance_product.agent_name'  =>  'required',
                'insurance_product.agent_code'  =>  'required',
                'insurance_product.agent_contact'  =>  'required',

                //  LOAN GIVEN
                'loan_given.borrower_name'  =>  'required',
                'loan_given.amount_due'  =>  'required',
                'loan_given.date_of_giving_loan'  =>  'required',
                'loan_given.rate_of_interest'  =>  'required',
                'loan_given.rate_pa_pm'  =>  'required',
                'loan_given.interest_calculation_method'  =>  'required',
                'loan_given.witness'  =>  'required',

                //   LOAN TAKEN
                'loan_taken.lender_name'    =>  'required',
                'loan_taken.amount_due'    =>  'required',
                'loan_taken.date_of_loan_start'    =>  'required',
                'loan_taken.rate_of_interest'    =>  'required',
                'loan_taken.rate_pa_pm'    =>  'required',
                'loan_taken.interest_calculation_method'    =>  'required',
                'loan_taken.witness'    =>  'required',

                //  MUTUAL FUND
                'mutual_fund.fund_house_name'   =>  'required',
                'mutual_fund.scheme_name'   =>  'required',
                'mutual_fund.units_held'   =>  'required',

                //  NPS
                'nps.holder_name'   =>  'required',
                'nps.permanent_retirement_account_number'   =>  'required',
                'nps.pension_fund_manager'   =>  'required',

                //  NSC
                'nsc.holder_name'   =>  'required',
                'nsc.certificate_number'   =>  'required',
                'nsc.amount'   =>  'required',
                'nsc.date_of_maturity'   =>  'required',
                'nsc.issuing_institution'   =>  'required',
                'nsc.issuing_institution_address'   =>  'required',

                //  PF
                'pf.holder_name'    =>  'required',
                'pf.pf_type'    =>  'required',
                'pf.pf_membership_number'    =>  'required',
                'pf.date_of_commencement_of_pf_membership'    =>  'required',
                'pf.eps_membership_number'    =>  'required',
                'pf.universal_account_number'    =>  'required',

                //  OTHER
                'other.investor_name'   =>  'required',
                'other.type_of_investment'   =>  'required',
                'other.document_number'   =>  'required',
                'other.amount'   =>  'required',
                'other.date_of_maturity'   =>  'required',

                //  RECURRING DEPOSIT
                'recurring_deposit.bank_name'   =>  'required',
                'recurring_deposit.other_bank'   =>  'required',
                'recurring_deposit.deposit_number'   =>  'required',
                'recurring_deposit.holder_name'   =>  'required',
                'recurring_deposit.booking_date'   =>  'required',
                'recurring_deposit.maturity_date'   =>  'required',
                'recurring_deposit.amount'   =>  'required',
            ];
        }

        public function messages()
        {
            return [
                //      MODES
                'mode.*.mode_type'  =>  'required',
                'mode.*.online_account_type'  =>  'required',
                'mode.*.physical_account_type'  =>  'required',

                //      CERTIFICATES
                'certificates.certificate_number.required'   =>  'Certificate name is required',
                'certificates.amount.required'   =>  'Amount is required',

                //      BOND AND DEBENTURES
                'bond_debenture.bond_debenture_name.required' => 'Bond/Debenture name is required',
                'bond_debenture.holder_name.required' => 'Holder name is required',
                'bond_debenture.booking_date.required' => 'Booking date is required',
                'bond_debenture.maturity_date.required' => 'Maturity date is required',

                //  CORPORATE DEPOSIT
                'corporate_deposit.corporate_name.required' =>  'Corporate name is required',
                'corporate_deposit.holder_name.required'    =>  'Holder name is required',
                'corporate_deposit.booking_date.required'   =>  'Booking date is required',
                'corporate_deposit.maturity_date.required' => 'Maturity date is required',

                // CREDIT CARD
                'credit_card.issuer_bank.required'  =>  'Issuer bank is required',
                'credit_card.issuer_other_bank.required' => 'Please fill other bank',
                'credit_card.credit_card_number.required'   =>  'Credit card number is required',
                'credit_card.card_type.required'    =>  'Credit cart type is required',

                // EQUITY SHARES LISTED
                'equity_shares_listed.demat_account_number.required' =>  'Demat account number is required',
                'equity_shares_listed.demat_account_number_other.required' => 'Please fill the other',
                'equity_shares_listed.share_name.required'   =>  'Share name is required',
                'equity_shares_listed.number_of_shares_held.required' => 'Share held is required',
            ];
        }
    }