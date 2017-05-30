<?php

    namespace Beyond\Finclosure\Services;

    use Beyond\Finclosure\Models\FinancialAccount;
    use Beyond\Finclosure\Models\BankAccount;
    use Beyond\Finclosure\Models\DematAccount;
    use Beyond\Finclosure\Models\MutualFund;
    use Beyond\Finclosure\Models\Locker;
    use Beyond\Finclosure\Models\JointAccountHolder;
    use Beyond\Finclosure\Models\Nominee;
    use Illuminate\Support\Facades\DB;

    class FinclosureService
    {
        const BANKACCOUNT   = 'bank_account';
        const DEMATACCOUNT  = 'demat_account';
        const MUTUALFUND    = 'mutual_fund';
        const LOCKER        =   'locker';

        public function getAccountTypes()
        {
            return [
                self::BANKACCOUNT => 'Bank Account',
                self::DEMATACCOUNT => 'Demat Account',
                self::MUTUALFUND => 'Mutual Fund',
                self::LOCKER => 'Locker'
            ];
        }

        public function getAccountByFinancialId(int $financal_account_id)
        {
            $financial_accounts = FinancialAccount::select('financial_accounts.*', DB::raw("CASE financial_accounts.type 
 WHEN 'bank_account' THEN bank_accounts.name
 WHEN 'demat_account' THEN demat_accounts.depository_participant
 WHEN 'mutual_fund' THEN mutual_funds.organisation_name
 WHEN 'locker' THEN lockers.bank_locker_agency
 ELSE '' END as institution_name"))
                ->leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->leftJoin('demat_accounts', 'demat_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->leftJoin('mutual_funds', 'mutual_funds.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->leftJoin('lockers', 'lockers.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->where('financial_accounts.financial_account_id', $financal_account_id)
                ->orderBy('updated_at', 'desc')
                ->get();
            return $financial_accounts;
        }

        public function getAccountsListByUserId($user_id)
        {
            $financial_accounts = FinancialAccount::select('financial_accounts.*', DB::raw("CASE 	financial_accounts.type 
 WHEN 'bank_account' THEN bank_accounts.name
 WHEN 'demat_account' THEN demat_accounts.depository_participant
 WHEN 'mutual_fund' THEN mutual_funds.organisation_name
 WHEN 'locker' THEN lockers.bank_locker_agency
 ELSE '' END as institution_name"))
                ->leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->leftJoin('demat_accounts', 'demat_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->leftJoin('mutual_funds', 'mutual_funds.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->leftJoin('lockers', 'lockers.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->where('user_id', $user_id)
                ->orderBy('updated_at', 'desc')
                ->get();
            return $financial_accounts;
        }

        public function getAccountListOfUserByType($user_id, $type)
        {
            $query   =   FinancialAccount::select('*');

            switch($type)
            {
                case 'bank_account':

                    $query->join('bank_accounts', 'bank_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id');
                break;

                case 'demat_account':

                    $query->join('demat_accounts', 'demat_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id');
                break;

                case 'mutual_fund':

                    $query->join('mutual_funds', 'mutual_funds.financial_account_id', '=', 'financial_accounts.financial_account_id');
                    break;

                case 'locker':

                    $query->join('lockers', 'lockers.financial_account_id', '=', 'financial_accounts.financial_account_id');
                    break;
            }

            $accounts   =   $query
                            //->join('nominees', 'nominee.financial_account_id', '=', 'financial_accounts.financial_account_id')
                            //->join('joint_account_holders', 'joint_account_holders.financial_account_id', '=', 'financial_accounts.financial_account_id')
                            ->where('financial_accounts.user_id', $user_id)
                            ->where('financial_accounts.type', $type)
                            ->orderBy('updated_at', 'desc')
                            ->get();

           return $accounts;
        }

        /*public function getUserFinancialAccountsWithRelations(int $user_id)
        {
            $full_info = FinancialAccount::with('bank_account')
                ->with('demat_account')
                ->with('mutual_fund')
                ->with('locker')
                ->with('nominees')
                ->with('joint_account_holders')
                ->where('financial_accounts.user_id', $user_id)
                ->get();

            return $full_info;
        }*/

        public function getAccountsListByUserIdWithPagination($user_id)
        {
            $financial_accounts = FinancialAccount::select('financial_accounts.*', DB::raw("CASE 	financial_accounts.type 
 WHEN 'bank_account' THEN bank_accounts.name
 WHEN 'demat_account' THEN demat_accounts.depository_participant
 WHEN 'mutual_fund' THEN mutual_funds.organisation_name
 WHEN 'locker' THEN lockers.bank_locker_agency
 ELSE '' END as institution_name"))
                ->leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->leftJoin('demat_accounts', 'demat_accounts.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->leftJoin('mutual_funds', 'mutual_funds.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->leftJoin('lockers', 'lockers.financial_account_id', '=', 'financial_accounts.financial_account_id')
                ->where('financial_accounts.user_id', $user_id)
                ->orderBy('financial_accounts.updated_at','desc')
                ->paginate();
            return $financial_accounts;
        }

        public function getDetialsByFinancialAccountId(int $financial_account_id)
        {
            $account = FinancialAccount::findOrFail($financial_account_id);

            $full_info = FinancialAccount::with($account->type)
                ->with('nominees')
                ->with('joint_account_holders')
                ->findOrFail($financial_account_id);

            return $full_info;
        }

        public function deleteByFinancialAccountId(int $financial_account_id)
        {
            $account = FinancialAccount::findOrFail($financial_account_id);
            switch($account->type)
            {
                case self::BANKACCOUNT:
                    FinancialAccount::where('financial_account_id', $account->financial_account_id)->delete();
                    BankAccount::where('financial_account_id', $account->financial_account_id)->delete();
                    Nominee::where('financial_account_id', $account->financial_account_id)->delete();
                    JointAccountHolder::where('financial_account_id', $account->financial_account_id)->delete();
                    break;
                case self::DEMATACCOUNT:
                    FinancialAccount::where('financial_account_id', $account->financial_account_id)->delete();
                    DematAccount::where('financial_account_id', $account->financial_account_id)->delete();
                    Nominee::where('financial_account_id', $account->financial_account_id)->delete();
                    JointAccountHolder::where('financial_account_id', $account->financial_account_id)->delete();
                    break;
                case self::MUTUALFUND:
                    FinancialAccount::where('financial_account_id', $account->financial_account_id)->delete();
                    MutualFund::where('financial_account_id', $account->financial_account_id)->delete();
                    Nominee::where('financial_account_id', $account->financial_account_id)->delete();
                    break;
                case self::LOCKER:
                    FinancialAccount::where('financial_account_id', $account->financial_account_id)->delete();
                    Locker::where('financial_account_id', $account->financial_account_id)->delete();
                    Nominee::where('financial_account_id', $account->financial_account_id)->delete();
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
                case self::BANKACCOUNT:
                    $bankAccount = new BankAccount();
                    $data['bank_account']['financial_account_id']= $data['financial_account_id'];
                    $bankAccount->fill($data['bank_account']);
                    $bankAccount->save();
                    $this->saveNominee($data);
                    $this->saveJointAccountHolder($data);

                    break;

                case self::DEMATACCOUNT:
                    $dematAccount = new DematAccount();
                    $data['demat_account']['financial_account_id']= $data['financial_account_id'];
                    $dematAccount->fill($data['demat_account']);
                    $dematAccount->save();
                    $this->saveNominee($data);
                    $this->saveJointAccountHolder($data);
                    break;

                case self::MUTUALFUND:
                    $mutualFund = new MutualFund();
                    $data['mutual_fund']['financial_account_id']= $data['financial_account_id'];
                    $mutualFund->fill($data['mutual_fund']);
                    $mutualFund->save();
                    $this->saveNominee($data);
                    break;

                case self::LOCKER:
                    $locker = new Locker();
                    $data['locker']['financial_account_id']= $data['financial_account_id'];
                    $locker->fill($data['locker']);
                    $locker->save();
                    $this->saveNominee($data);
                    break;
            }
            $data = $this->getAccountByFinancialId( $financialAccount->financial_account_id);
            return $data[0];
        }

        public function update(int $financial_account_id, array $data)
        {
            $finclosureAccount = FinancialAccount::findOrFail($financial_account_id);
            $finclosureAccount->fill($data);
            $finclosureAccount->save();

            switch($data['type'])
            {
                case self::BANKACCOUNT:
                    $bankAccount = BankAccount::where('financial_account_id', $data['financial_account_id'])->firstOrFail();
                    $bankAccount->fill($data['bank_account']);
                    $bankAccount->save();
                    $this->saveNominee($data);
                    $this->saveJointAccountHolder($data);

                    break;

                case self::DEMATACCOUNT:
                    $dematAccount = DematAccount::where('financial_account_id', $data['financial_account_id'])->firstOrFail();
                    $dematAccount->fill( $data['demat_account']);
                    $dematAccount->save();
                    $this->saveNominee($data);
                    $this->saveJointAccountHolder($data);
                    break;

                case self::MUTUALFUND:
                    $mutualFund = MutualFund::where('financial_account_id', $data['financial_account_id'])->firstOrFail();
                    $data['holder_name'] = isset($data['holder_name']) ? $data['holder_name'] : '';
                    $mutualFund->fill($data['mutual_fund']);
                    $mutualFund->save();
                    $this->saveNominee($data);
                    break;

                case self::LOCKER:
                    $locker = Locker::where('financial_account_id', $data['financial_account_id'])->firstOrFail();
                    $locker->fill($data['locker']);
                    $locker->save();
                    $this->saveNominee($data);
                    break;
            }
            $data = $this->getAccountByFinancialId($finclosureAccount->financial_account_id);
            return $data[0];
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

            if(!empty($data['delete_nominees']))
            {
                Nominee::whereIn('nominee_id', $data['delete_nominees'])->delete();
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

            if(!empty($data['delete_joint_account_holders']))
            {
                JointAccountHolder::whereIn('joint_account_id', $data['delete_joint_account_holders'])->delete();
            }
        }
    }