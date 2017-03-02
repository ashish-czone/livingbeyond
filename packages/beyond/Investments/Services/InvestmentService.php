<?php
    namespace Beyond\Investments\Services;

    use Beyond\Investments\Models\Investment;
    use Beyond\Investments\Models\FixedDeposit;
    use Beyond\Investments\Models\Mode;
    use Beyond\Investments\Models\Nominee;
    use Beyond\Investments\Models\CorporateDeposit;
    use Beyond\Investments\Models\CorporateCertificate;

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

        public function save(array $data)
        {
            $investment = new Investment();
            $investment->fill($data);
            $investment->save();
            $data['investment_id'] = $investment->investment_id;

            switch($investment->investment_type)
            {
                case 'fixed_deposit':
                    $fd = new FixedDeposit();
                    $data['fixed_deposit']['investment_id'] = $data['investment_id'];
                    $fd->fill($data['fixed_deposit']);
                    $fd->save();
                    $this->saveMode($data['fixed_deposit']);
                    $this->saveNominee($data);
                    break;

                case 'corporate_deposit':
                    $cd = new CorporateDeposit();
                    $data['corporate_deposit']['investment_id'] = $data['investment_id'];
                    $cd->fill($data['corporate_deposit']);
                    $cd->save();
                    $this->saveCorporateCertificates($data['corporate_deposit']);
                    $this->saveNominee($data);
                    break;

                case 'bond_debenture':

                    break;

                case 'recurring_deposit':
                    break;
            }
        }

        private function saveCorporateCertificates(array $data)
        {
            if(!empty($data['certificates']))
            {
                foreach($data['certificates'] as $certi)
                {
                    $certificate = isset($certi['certificate_id']) ? CorporateCertificate::findOrFail($certi['certificate_id']) : new CorporateCertificate();

                    $certificate->fill($certi);
                    $certificate->investment_id = $data['investment_id'];
                    $certificate->save();
                }
            }

            if(!empty($data['delete_certificates']))
            {
                Nominee::whereIn('certificate_id', $data['delete_certificates'])->delete();
            }
        }

        private function saveNominee(array $data)
        {
            if(!empty($data['nominees']))
            {
                foreach ($data['nominees'] as $nomi)
                {
                    $nominee = isset($nomi['investment_nominee_id']) ? Nominee::findOrFail($nomi['investment_nominee_id']) : new Nominee();
                    $nominee->fill($nomi);
                    $nominee->investment_id = $data['investment_id'];
                    $nominee->save();
                }
            }

            if(!empty($data['delete_nominees']))
            {
                Nominee::whereIn('investment_nominee_id', $data['delete_nominees'])->delete();
            }
        }

        private function saveMode(array $data)
        {
            $mode = new Mode();
            $mode->fill($data);
            $mode->save();

            return $mode;
        }


    }