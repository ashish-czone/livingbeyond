<?php
    namespace Beyond\Investments\Services;

    use Beyond\Documents\Models\Document;
    use Beyond\Investments\Models\Investment;
    use Beyond\Investments\Models\FixedDeposit;
    use Beyond\Investments\Models\Mode;
    use Beyond\Investments\Models\Nominee;
    use Beyond\Investments\Models\CorporateDeposit;
    use Beyond\Investments\Models\BondDebenture;
    use Beyond\Investments\Models\NPS;
    use Beyond\Investments\Models\NSC;
    use Beyond\Investments\Models\Other;
    use Beyond\Investments\Models\PF;
    use Beyond\Investments\Models\RecurringDeposit;
    use Beyond\Investments\Models\EquityListed;
    use Beyond\Investments\Models\EquityUnlisted;
    use Beyond\Investments\Models\MutualFund;
    use Beyond\Investments\Models\CreditCard;
    use Beyond\Investments\Models\LoanGiven;
    use Beyond\Investments\Models\LoanTaken;
    use Beyond\Investments\Models\InsuranceProduct;
    use Beyond\Documents\Services\DocumentService;
    use Illuminate\Support\Facades\DB;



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
        // below constant is getting used in documents to sync documents and investments
        const OnlyForInvestmentDocuments              =   'finclosure_docs';

        protected $_documentService;

        public function __construct(DocumentService $documentService){
            $this->_documentService = $documentService;
        }

        public function getInvestmentsDocType()
        {
            return [
                self::OnlyForInvestmentDocuments  =>  'Finclosure Documents'
            ];
        }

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

        public function delete($investment_id)
        {
            $investment = Investment::findOrFail($investment_id);
            switch($investment->investment_type)
            {
                case 'fixed_deposit':
                    $investment->fixed_deposit()->delete();
                    break;
                case 'corporate_deposit':
                    $investment->corporate_deposit()->delete();
                    break;
                case 'bond_debenture':
                    $investment->bond_debenture()->delete();
                    break;
                case 'recurring_deposit':
                    $investment->recurring_deposit()->delete();
                    break;
                case 'equity_shares_listed':
                    $investment->equity_shares_listed()->delete();
                    break;
                case 'equity_shares_unlisted':
                    $investment->equity_shares_unlisted()->delete();
                    break;
                case 'mutual_fund':
                    $investment->mutual_fund()->delete();
                    break;
                case 'credit_card':
                    $investment->credit_card()->delete();
                    break;
                case 'loan_given':
                    $investment->loan_given()->delete();
                    break;
                case 'loan_taken':
                    $investment->loan_taken()->delete();
                    break;
                case 'insurance_product':
                    $investment->insurance_product()->delete();
                    break;
                case 'nsc':
                    $investment->nsc()->delete();
                    break;
                case 'nps':
                    $investment->nps()->delete();
                    break;
                case 'pf':
                    $investment->pf()->delete();
                    break;
                case 'other':
                    $investment->other()->delete();
                    break;
            }
            
            // delete document with media
            $documents = $investment->documents()->select('document_id')->get();
            foreach ($documents as $document)
            {
                $this->_documentService->deleteDocument($document->document_id);
            }

            $investment->mode()->delete();
            $investment->nominees()->delete();
            $investment->delete();
        }

        private function getModelByInvestmentType(string $investment_type)
        {
            $model = NULL;
            switch($investment_type)
            {
                case 'fixed_deposit':
                    $model = FixedDeposit::class;
                    break;
                case 'corporate_deposit':
                    $model = CorporateDeposit::class;
                    break;
                case 'bond_debenture':
                    $model = BondDebenture::class;
                    break;
                case 'recurring_deposit':
                    $model = RecurringDeposit::class;
                    break;
                case 'equity_shares_listed':
                    $model = EquityListed::class;
                    break;
                case 'equity_shares_unlisted':
                    $model = EquityUnlisted::class;
                    break;
                case 'mutual_fund':
                    $model = MutualFund::class;
                    break;
                case 'credit_card':
                    $model = CreditCard::class;
                    break;
                case 'loan_given':
                    $model = LoanGiven::class;
                    break;
                case 'loan_taken':
                    $model = LoanTaken::class;
                    break;
                case 'insurance_product':
                    $model = InsuranceProduct::class;
                    break;
                case 'nsc':
                    $model = NSC::class;
                    break;
                case 'nps':
                    $model = NPS::class;
                    break;
                case 'pf':
                    $model = PF::class;
                    break;
                case 'other':
                    $model = Other::class;
                    break;
                default :
                    $model = NULL;
            }
            return $model;
        }

        public function getDataByInvestmentType($investment_type)
        {
            $model = NULL;
            switch($investment_type)
            {
                case 'fixed_deposit':
                    $model = Investment::select('fixed_deposit_id', 'investments.investment_id', DB::raw('CASE investments_fixed_deposits.bank_name  
WHEN 0 THEN investments_fixed_deposits.other_bank ELSE bank_accounts.name END as bank_name'), 'deposit_number', 'holder_name', 'booking_date', 'maturity_date', 'amount')
                        ->join('investments_fixed_deposits', 'investments_fixed_deposits.investment_id', '=', 'investments.investment_id')
                        ->leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'investments_fixed_deposits.bank_name')
                    ->leftJoin('users', 'users.id', '=', 'investments.user_id')
                    ;
                    break;
                case 'corporate_deposit':
                    $model = Investment::select('investments_corporate_deposits.*')
                            ->join('investments_corporate_deposits', 'investments_corporate_deposits.investment_id', '=', 'investments.investment_id')
                            ->leftJoin('users', 'users.id', '=', 'investments.user_id')
                                ;
                    break;
                case 'bond_debenture':
                    $model = Investment::select('investments_bond_debentures.*')
                            ->join('investments_bond_debentures', 'investments_bond_debentures.investment_id', '=', 'investments.investment_id')
                            ->leftJoin('users', 'users.id', '=', 'investments.user_id')
                            ;
                    break;
                case 'recurring_deposit':
                    $model = Investment::select('investments_recurring_deposits.*',
                        DB::raw('CASE investments_recurring_deposits.bank_name WHEN 0 THEN investments_recurring_deposits.other_bank ELSE bank_accounts.name END as bank_name'))
                        ->join('investments_recurring_deposits', 'investments_recurring_deposits.investment_id', '=', 'investments.investment_id')
                        ->leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'investments_recurring_deposits.bank_name')
                        ->leftJoin('users', 'users.id', '=', 'investments.user_id')
                        ;
                    break;
                case 'equity_shares_listed':
                    $model = Investment::select('investments_equity_shares_listed.*',
                        DB::raw('CASE investments_equity_shares_listed.demat_account_number WHEN 0 THEN investments_equity_shares_listed.demat_account_number_other ELSE demat_accounts.depository_participant END as 	depository_participant'), 'financial_accounts.account_number as demat_account_no')
                        ->join('investments_equity_shares_listed', 'investments_equity_shares_listed.investment_id', '=', 'investments.investment_id')
                    ->leftJoin('demat_accounts', 'demat_accounts.financial_account_id', '=', 'investments_equity_shares_listed.demat_account_number')
                   ->leftJoin('financial_accounts', 'financial_accounts.financial_account_id', '=', 'investments_equity_shares_listed.demat_account_number')
                    ->leftJoin('users', 'users.id', '=', 'investments.user_id')
                ;
                    break;
                case 'equity_shares_unlisted':
                    $model = Investment::select('investments_equity_shares_unlisted.*')
                                ->join('investments_equity_shares_unlisted', 'investments_equity_shares_unlisted.investment_id', '=', 'investments.investment_id')
                        ->leftJoin('users', 'users.id', '=', 'investments.user_id')
                    ;
                    break;
                case 'mutual_fund':
                    $model = Investment::select('investments_mutual_funds.*')
                            ->join('investments_mutual_funds', 'investments_mutual_funds.investment_id', '=', 'investments.investment_id')
                            ->leftJoin('users', 'users.id', '=', 'investments.user_id')
                            ;
                    break;
                case 'credit_card':
                    $model = Investment::select('investments_credit_cards.*',  DB::raw('CASE investments_credit_cards.issuer_bank WHEN 0 THEN investments_credit_cards.issuer_other_bank ELSE bank_accounts.name END as bank_name'))
                            ->join('investments_credit_cards', 'investments_credit_cards.investment_id', '=', 'investments.investment_id')
                            ->leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'investments_credit_cards.issuer_bank')
                            ->leftJoin('users', 'users.id', '=', 'investments.user_id')
                        ;
                    break;
                case 'loan_given':
                    $model = Investment::select('investments_loans_given.*')
                            ->join('investments_loans_given', 'investments_loans_given.investment_id', '=', 'investments.investment_id')
                            ->leftJoin('users', 'users.id', '=', 'investments.user_id');
                    break;
                case 'loan_taken':
                    $model = Investment::select('investments_loans_taken.*')
                            ->join('investments_loans_taken', 'investments_loans_taken.investment_id', '=', 'investments.investment_id')
                            ->leftJoin('users', 'users.id', '=', 'investments.user_id');
                    break;
                case 'insurance_product':
                    $model =    Investment::select('investments_insurance_products.*')
                                ->join('investments_insurance_products', 'investments_insurance_products.investment_id', '=', 'investments.investment_id')
                                ->leftJoin('consultants', 'consultants.consultant_id', '=', 'investments_insurance_products.service_provider_personnel')

                        ->leftJoin('users', 'users.id', '=', 'investments.user_id');
                    break;
                case 'nsc':
                    $model = Investment::select('investments_national_savings_certificates.*')
                            ->join('investments_national_savings_certificates', 'investments_national_savings_certificates.investment_id', '=',  'investments.investment_id')
                            ->leftJoin('users', 'users.id', '=', 'investments.user_id');
                    break;
                case 'nps':
                    $model = Investment::select('investments_national_pension_scheme.*')
                            ->join('investments_national_pension_scheme', 'investments_national_pension_scheme.investment_id', '=',  'investments.investment_id')
                            ->leftJoin('users', 'users.id', '=', 'investments.user_id');
                    break;
                case 'pf':
                    $model = Investment::select('investments_provident_funds.*')
                            ->join('investments_provident_funds', 'investments_provident_funds.investment_id', '=', 'investments.investment_id')
                        ->leftJoin('users', 'users.id', '=', 'investments.user_id');
                    break;
                case 'other':
                    $model = Investment::select('investments_others.*')
                            ->join('investments_others', 'investments_others.investment_id', '=', 'investments.investment_id')
                        ->leftJoin('users', 'users.id', '=', 'investments.user_id');
                    break;
                default :
                    $model = NULL;
            }

            return $model;
        }

        public function getInvestmentById($user_id, $id)
        {
            $investment = Investment::findOrFail($id);

            $result = Investment::with($investment->investment_type)
                        ->with('documents.media')
                        ->with('nominees')
                        ->with('mode')
                        ->where('user_id', $user_id)
                        ->findOrFail($id);

            return $result;

        }

        public function getUserInvestmentsByType($user_id, $type)
        {

            $result = Investment::with($type)
                ->where('user_id', $user_id)
                ->where('investment_type',$type)
                ->with('documents.media')
                ->with('nominees')
                ->with('mode');

            switch ($type)
            {
                case 'fixed_deposit':
                    $result->with('fixed_deposit.financial_account.bank_account');
                    break;

                case 'recurring_deposit':
                    $result->with('recurring_deposit.financial_account.bank_account');
                    break;
                case 'equity_shares_listed':
                    $result->with('equity_shares_listed.financial_account.demat_account');
                    break;

                case 'credit_card':
                    $result->with('credit_card.financial_account.bank_account');
                    break;

                case 'insurance_product':
                    $result->with('insurance_product.consultant');
                    break;
            }

                //->with('fixed_deposit.financial_account.bank_account')
            $result =  $result->orderBy('investments.updated_at', 'desc')
                        ->get();

            return $result;

        }

        public function getInvestmentsByTypeWithPagination(int $user_id, string $investment_type)
        {
            $obj = $this->getDataByInvestmentType($investment_type)
                    ->where('investments.user_id', $user_id)
                    ->orderBy('investments.updated_at','desc');
            $result = $obj->paginate();

            return $result;
        }

        public function getInvestmentsByType($user_id, $investment_type)
        {
            $obj = $this->getDataByInvestmentType($investment_type)
                ->where('investments.user_id', $user_id)
                ->orderBy('investments.updated_at','desc');
            $result = $obj->get();

            return $result;
        }

        private function checkCanUploadAllFiles($user_id, $files)
        {
            $totalFileSize=0;
            foreach ($files as $file)
            {
                $totalFileSize+=$file->getClientSize();
            }
            $userData   =   DocumentService::getSizeOfUserDocuments($user_id);

            $occupied   =   $userData['occupied']+round(($totalFileSize/1024)/1024, 1);

            $response   =   $userData['allowed'] > $occupied;

            return $response;

        }

        public function save(array $data)
        {

            // notify user is filesize is greater than allowed size
            if(!empty($data['image']))
            {
                if(!$this->checkCanUploadAllFiles($data['user_id'], $data['image']))
                {
                    return false;
                }
            }

            $investment = new Investment();
            $investment->fill($data);
            $investment->save();
            $data[$data['investment_type']]['investment_id'] = $investment->investment_id;
            $data['investment_id'] = $investment->investment_id;

            $model = $this->getModelByInvestmentType($investment->investment_type);
            $model = new $model();
            $model->fill($data[$investment->investment_type]);
            $model->save();

            $this->saveMode($data);
            $this->saveNominee($data);


            $this->saveDocuments($data);

            $data = $this->getDataByInvestmentType($investment->investment_type)->where('investments.investment_id', $investment->investment_id)->first();

            return $data;
        }

        public function update(int $investment_id, array $data)
        {
            // notify user is filesize is greater than allowed size
            if(!empty($data['image']))
            {
                if(!$this->checkCanUploadAllFiles($data['user_id'], $data['image']))
                {
                    return false;
                }
            }

            $investment = Investment::findOrFail($investment_id);
            $investment->fill($data);
            $investment->save();

            $obj = $this->getModelByInvestmentType($investment->investment_type);
            $inner = $obj::where('investment_id', $investment->investment_id)->firstOrFail();
            $inner->fill($data[$investment->investment_type]);
            $inner->save();

            $this->saveMode($data);

            $this->saveNominee($data);

           $this->saveDocuments($data);

            $data = $this->getDataByInvestmentType($investment->investment_type)->where('investments.investment_id', $investment->investment_id)->first();


            return $data;
        }

        private function saveDocuments(array $data)
        {
            if(!empty($data['documents']))
            {
                // for edit
                foreach ($data['documents'] as $document)
                {
                    /*$doc    =   Document::findOrFail($document['document_id']);
                    $doc->fill($document);
                    $doc->save();*/
                    $this->_documentService->updateDocument($document['document_id'], $document);
                }
            }

            if(!empty($data['delete_documents']))
            {
                foreach($data['delete_documents'] as $document_id)
                {
                    $this->_documentService->deleteDocument($document_id);
                }
            }

            // returns true if any file escaped due to file size allowed by system

            $filesEscaped  =   false;

            if(!empty($data['image']))
            {
                foreach($data['image'] as $key=>$file)
                {
                    $file_name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $document    =    $this->_documentService->addDocument([
                        'investment_id' =>  $data['investment_id'],
                        'type' => self::OnlyForInvestmentDocuments,
                        'title' => isset($data['file_titles'][$key])&&(trim($data['file_titles'][$key])!='') ? $data['file_titles'][$key] : $file_name,
                        'owner_id' => $data['owner_id'],
                        'epilogue' => $data['epilogue'],
                        'created_by' => $data['created_by'],
                        'updated_by' => $data['updated_by'],
                        'file' => $file,
                    ]);

                    if(!$document)
                    {
                        $filesEscaped  =   true;
                    }
                }
                return $filesEscaped;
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
            if(!empty($data['mode']))
            {
                $mode = isset($data['mode']['mode_id']) ? Mode::findOrFail($data['mode']['mode_id']) : new Mode();
                $mode->fill($data['mode']);
                $mode->investment_id = $data['investment_id'];
                $mode->save();
                return $mode;
            }
        }
    }