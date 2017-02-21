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
        public function getAccountsListByUserId($user_id)
        {
            $financial_accounts = FinancialAccount::where('user_id', $user_id)
                ->orderBy('updated_at', 'desc')
                ->get();
            return $financial_accounts;
        }

        public function getDetialsByFinancialAccountId(int $financial_account_id)
        {
            $account = FinancialAccount::findOrFail($financial_account_id);

            $full_info = FinancialAccount::with('nominees')
                ->with('joint_account_holders')
                ->with($account->type)
                ->findOrFail($financial_account_id);

            return $full_info;
        }

        public function deleteByFinancialAccountId(int $financial_account_id)
        {
            $account = FinancialAccount::findOrFail($financial_account_id);
            switch($account->type)
            {
                case 'bank_account':
                    FinancialAccount::join('bank_accounts', 'bank_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->join('nominees', 'nominees.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->join('joint_account_holders', 'joint_account_holders.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->where('financial_accounts.financial_account_id', $account->financial_account_id)
                        ->delete();
                    break;
                case 'demat_account':
                    FinancialAccount::join('demat_accounts', 'demat_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->join('nominees', 'nominees.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->join('joint_account_holders', 'joint_account_holders.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->where('financial_accounts.financial_account_id', $account->financial_account_id)
                        ->delete();
                    break;
                case 'mutual_fund':
                    FinancialAccount::join('mutual_funds', 'mutual_funds.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->join('nominees', 'nominees.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->where('financial_accounts.financial_account_id', $account->financial_account_id)
                        ->delete();
                    break;
                case 'locker':
                    FinancialAccount::join('bank_accounts', 'bank_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->join('nominees', 'nominees.financial_account_id', '=', 'financial_accounts.financial_account_id')
                        ->where('financial_accounts.financial_account_id', $account->financial_account_id)
                        ->delete();
                    break;
            }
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
            return $this->getDetialsByFinancialAccountId($financialAccount->financial_account_id);
        }

        public function update(array $data)
        {
            $finclosureAccount = FinancialAccount::findOrFail($data['financial_account_id']);
            $finclosureAccount->fill($data);
            $finclosureAccount->save();

            switch($data['type'])
            {
                case 'bank_account':
                    $bankAccount = BankAccount::findOrFail($data['bank_account_id']);
                    $bankAccount->fill($data);
                    $bankAccount->save();
                    $this->saveNominee($data);
                    $this->saveJointAccountHolder($data);

                    break;

                case 'demat_account':
                    $dematAccount = DematAccount::findOrFail($data['demat_account_id']);
                    $dematAccount->fill($data);
                    $dematAccount->save();
                    $this->saveNominee($data);
                    $this->saveJointAccountHolder($data);
                    break;

                case 'mutual_fund':
                    $mutualFund = MutualFund::findOrFail($data['mutual_fund_id']);
                    $data['holder_name'] = isset($data['holder_name']) ? $data['holder_name'] : '';
                    $mutualFund->fill($data);
                    $mutualFund->save();
                    $this->saveNominee($data);
                    break;

                case 'locker':
                    $locker = Locker::findOrFail($data['locker']);
                    $locker->fill($data);
                    $locker->save();
                    $this->saveNominee($data);
                    break;
            }
            return $this->getDetialsByFinancialAccountId($data['financial_account_id']);
        }

        private function saveNominee(array $data)
        {
            if(!empty($data['nominees']))
            {
                foreach ($data['nominees'] as $nomi)
                {
                    $nominee = isset($nomi['nominee_id']) ? Nominee::findOrFail($nomi['nominee_id']) : new Nominee();
                    $nominee->fill($nomi);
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
                    $joint_account_holder = isset($joint_holder['joint_account_id']) ? JointAccountHolder::findOrFail($joint_holder['joint_account_id']) : new JointAccountHolder();
                    $joint_account_holder->fill($joint_holder);
                    $joint_account_holder->financial_account_id = $data['financial_account_id'];
                    $joint_account_holder->save();
                }
            }
        }
    }