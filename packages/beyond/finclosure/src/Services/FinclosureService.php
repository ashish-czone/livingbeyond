<?php

    namespace Beyond\Finclosure\Services;

    use Beyond\Finclosure\Models\FinancialAccount;
    use Beyond\Finclosure\Models\BankAccount;
    use Beyond\Finclosure\Models\DematAccount;
    use Beyond\Finclosure\Models\MutualFund;
    use Beyond\Finclosure\Models\Locker;
    use Beyond\Finclosure\Models\JointAccountHolder;
    use Beyond\Finclosure\Models\Nominee;

    class FinclosureService
    {
        public function save(array $data)
        {
            $financialAccount = new FinancialAccount();
            $financialAccount->fill($data);
            $financialAccount->save();

            $data['financial_account_id'] = $financialAccount->financial_account_id;

            switch($data['type'])
            {
                case 'bank_account':
                    $bankAccount = new BankAccount();
                    $bankAccount->fill($data);
                    $bankAccount->save();
                    $this->saveNominee($data);
                    $this->saveJointAccountHolder($data);

                break;

                case 'demat_account':
                    $dematAccount = new DematAccount();
                    $dematAccount->fill($data);
                    $dematAccount->save();
                    $this->saveNominee($data);
                    $this->saveJointAccountHolder($data);
                break;

                case 'mutual_fund':
                    $mutualFund = new MutualFund();
                    $mutualFund->fill($data);
                    $mutualFund->save();
                    $this->saveNominee($data);
                break;

                case 'locker':
                    $locker = new Locker();
                    $locker->fill($data);
                    $locker->save();
                    $this->saveNominee($data);
                break;
            }
        }

        public function edit()
        {

        }

        public function update(array $data)
        {}

        public function delete(int $id)
        {}

        private function saveNominee(array $data)
        {
            if(!empty($data['nominees']))
            {
                foreach ($data['nominees'] as $nominee)
                {
                    // code here
                }
            }
        }

        private function saveJointAccountHolder(array $data)
        {

        }
    }