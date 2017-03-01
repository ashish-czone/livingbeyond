<?php
    namespace Beyond\Investments\Services;

    class InvestmentService
    {
        const FixedDeposit                  =   'fixed_deposit';
        const CorporateDeposit              =   'corporate_deposit';
        const BondDebentures                =   'bond_debenture';
        const RecurringDeposit              =   'recurring_deposit';
        const EquitySharesListed            =   'equity_shares_listed';
        const EquitySharesUnlisted          =   'equity_shares_unlisted';
        const MutualFunds                   =   'mutual_fund';
        const CreditCards                   =   'credit_card';
        const LoansGiven                    =   'loan_given';
        const LoansTaken                    =   'loan_taken';
        const InsuranceProducts             =   'insurance_product';
        const NationalSavingsCertificates   =   'nsc';
        const NationalPensionScheme         =   'nps';
        const ProvidentFund                 =   'pf';
        const Others                        =   'other';


        public function getInvestmentTypes()
        {
            return [
                    self::FixedDeposit              => 'Fixed Deposit',
                    self::CorporateDeposit          => 'Corporate Deposit',
                    self::BondDebentures            => 'Bonds/Debentures',
                    self::RecurringDeposit          => 'Recurring Deposit',
                    self::EquitySharesListed        => 'Equity Shares',
                    self::EquitySharesUnlisted      => 'Equity Shares – Privately held in Unlisted Companies',
                    self::MutualFunds               => 'Mutual Funds',
                    self::CreditCards               => 'Credit Cards',
                    self::LoansGiven                => 'Loan Given',
                    self::LoansTaken                => 'Loan Taken',
                    self::InsuranceProducts         => 'Insurance Products',
                    self::NationalSavingsCertificates => 'National Savings Certificates',
                    self::ProvidentFund             => 'Provident Fund',
                    self::NationalPensionScheme     => 'National Pension Scheme',
                    self::Others                    => 'Others'
                ];
        }

    }