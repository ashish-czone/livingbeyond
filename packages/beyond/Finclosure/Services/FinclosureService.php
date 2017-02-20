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
        public function getAccountByUserId(int $user_id)
        {
            $financial_account = FinancialAccount::with('nominees')
                                ->with('joint_account_holders')
                                ->leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                                ->leftJoin('demat_accounts', 'demat_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                                ->leftJoin('mutual_funds', 'mutual_funds.financial_account_id', '=', 'financial_accounts.financial_account_id')
                                ->leftJoin('lockers', 'lockers.financial_account_id', '=', 'financial_accounts.financial_account_id')
                                ->where('user_id', $user_id)
                                ->get();
            return $financial_account;
        }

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
                    $data['holder_name'] = isset($data['holder_name'])?$data['holder_name']:'';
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
                foreach ($data['nominees'] as $nomi)
                {
                    $nominee = new Nominee();
                    $nominee->name = $nomi['name'];
                    $nominee->financial_account_id = $data['financial_account_id'];
                    $nominee->save();
                }
            }
        }

        private function saveJointAccountHolder(array $data)
        {
            if(!empty($data['joint_account_holders']))
            {
                foreach ($data['joint_account_holders'] as $joint_holder)
                {
                    $joint_account_holder = new JointAccountHolder();
                    $joint_account_holder->name = $joint_holder['name'];
                    $joint_account_holder->financial_account_id = $data['financial_account_id'];
                    $joint_account_holder->save();
                }
            }
        }
    }