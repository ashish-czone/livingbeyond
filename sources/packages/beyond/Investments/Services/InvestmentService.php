<?php
    namespace Beyond\Investments\Services;

    use Beyond\Documents\Models\Document;
    use Beyond\Investments\Models\Attachment;
    use Beyond\Investments\Models\Investment;
    use Beyond\Investments\Models\FixedDeposit;
    use Beyond\Investments\Models\Mode;
    use Beyond\Investments\Models\Nominee;
    use Beyond\Investments\Models\CorporateDeposit;
    use Beyond\Investments\Models\CorporateCertificate;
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

        protected $_documentService;

        public function __construct(DocumentService $documentService){
            $this->_documentService = $documentService;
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

        public function delete(int $investment_id)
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
                    $investment->credit_card()->delte();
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
            $investment->certificate()->delete();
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

        private function getDataByInvestmentType(string $investment_type)
        {
            $model = NULL;
            switch($investment_type)
            {
                case 'fixed_deposit':
                    $model = new FixedDeposit();
                    $model = $model->select('fixed_deposit_id', 'investment_id', DB::raw('CASE investments_fixed_deposits.bank_name 
WHEN 0 THEN investments_fixed_deposits.other_bank ELSE bank_accounts.name END as bank_name'), 'deposit_number', 'holder_name', 'booking_date', 'maturity_date', 'amount');
                    $model = $model->leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'investments_fixed_deposits.bank_name');
                    break;
                case 'corporate_deposit':
                    $model = new CorporateDeposit();
                    break;
                case 'bond_debenture':
                    $model = new BondDebenture();
                    break;
                case 'recurring_deposit':
                    $model = new RecurringDeposit();
                    $model = $model->select('investments_recurring_deposits.*',
                        DB::raw('CASE investments_recurring_deposits.bank_name WHEN 0 THEN investments_recurring_deposits.other_bank ELSE bank_accounts.name END as bank_name'));
                    $model = $model->leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'investments_recurring_deposits.bank_name');
                    break;
                case 'equity_shares_listed':
                    $model = new EquityListed();
                    $model = $model->select('investments_equity_shares_listed.*',
                        DB::raw('CASE investments_equity_shares_listed.demat_account_number WHEN 0 THEN investments_equity_shares_listed.demat_account_number_other ELSE demat_accounts.depository_participant END as 	depository_participant'), 'financial_accounts.account_number as demat_account_no');
                    $model = $model->leftJoin('demat_accounts', 'demat_accounts.financial_account_id', '=', 'investments_equity_shares_listed.demat_account_number');
                    $model = $model->leftJoin('financial_accounts', 'financial_accounts.financial_account_id', '=', 'investments_equity_shares_listed.demat_account_number');
                    break;
                case 'equity_shares_unlisted':
                    $model = new EquityUnlisted();
                    break;
                case 'mutual_fund':
                    $model = new MutualFund();
                    break;
                case 'credit_card':
                    $model = new CreditCard();
                    $model::leftJoin('bank_accounts', 'bank_accounts.financial_account_id', '=', 'investments_credit_cards.issuer_bank');
                    break;
                case 'loan_given':
                    $model = new LoanGiven();
                    break;
                case 'loan_taken':
                    $model = new LoanTaken();
                    break;
                case 'insurance_product':
                    $model = new InsuranceProduct();
                    $model::leftJoin('consultants', 'bank_accounts.financial_account_id', '=', 'investments_insurance_products.service_provider_personnel');
                    break;
                case 'nsc':
                    $model = new NSC();
                    break;
                case 'nps':
                    $model = new NPS();
                    break;
                case 'pf':
                    $model = new PF();
                    break;
                case 'other':
                    $model = new Other();
                    break;
                default :
                    $model = NULL;
            }

            return $model;
        }

        public function getInvestmentById(int $id)
        {
            $investment = Investment::findOrFail($id);

            $result = Investment::with($investment->investment_type)
                        ->with('documents.media')
                        ->with('nominees')
                        ->with('mode')
                        ->with('certificate')
                        ->findOrFail($id);
            return $result;

        }

        public function getInvestmentsByType(string $investment_type)
        {
            $obj = $this->getDataByInvestmentType($investment_type);
            $result = $obj->get();

            return $result;
        }

        public function save(array $data)
        {
            $investment = new Investment();
            $investment->fill($data);
            $investment->save();
            $data[$data['investment_type']]['investment_id'] = $investment->investment_id;
            $data['investment_id'] = $investment->investment_id;


            switch($investment->investment_type)
            {
                case 'fixed_deposit':
                    $fd = new FixedDeposit();
                    $fd->fill($data['fixed_deposit']);
                    $fd->save();
                    $this->saveMode($data);
                    $this->saveNominee($data);
                    break;

                case 'corporate_deposit':
                    $cd = new CorporateDeposit();
                    $cd->fill($data);
                    $cd->save();
                    $this->saveMode($data);
                    $this->saveCorporateCertificates($data);
                    $this->saveNominee($data);
                    break;

                case 'bond_debenture':
                    $bd = new BondDebenture();
                    $bd->fill($data['bond_debenture']);
                    $bd->save();
                    $this->saveMode($data);
                    $this->saveCorporateCertificates($data);
                    $this->saveNominee($data);
                    break;

                case 'recurring_deposit':
                    $rd = new RecurringDeposit();
                    $rd->fill($data['recurring_deposit']);
                    $rd->save();
                    $this->saveMode($data);
                    $this->saveNominee($data);
                    break;

                case 'equity_shares_listed':
                    $esl = new EquityListed();
                    $esl->fill($data['equity_shares_listed']);
                    $esl->save();
                    break;

                case 'equity_shares_unlisted':
                    $esu = new EquityUnlisted();
                    $esu->fill($data['equity_shares_unlisted']);
                    $esu->save();
                    $this->saveMode($data);
                    break;

                case 'mutual_fund':
                    $mf = new MutualFund();
                    $mf->fill($data['mutual_fund']);
                    $mf->save();
                    $this->saveMode($data);
                    $this->saveNominee($data);
                    break;

                case 'credit_card':
                    $cc = new CreditCard();
                    $cc->fill($data['credit_card']);
                    $cc->save();
                    break;

                case 'loan_given':
                    $lg = new LoanGiven();
                    $lg->fill($data['loan_given']);
                    $lg->save();
                     break;

                case 'loan_taken':
                    $lt = new LoanTaken();
                    $lt->fill($data['loan_taken']);
                    $lt->save();
                    break;

                case 'insurance_product':
                    $ip = new InsuranceProduct();
                    $ip->fill($data['insurance_product']);
                    $ip->save();
                    $this->saveMode($data);
                    $this->saveNominee($data);
                    break;

                case 'nsc':
                    $nsc = new NSC();
                    $nsc->fill($data['nsc']);
                    $nsc->save();
                    break;

                case 'nps':
                    $nps = new NPS();
                    $nps->fill($data['nps']);
                    $nps->save();
                    break;

                case 'pf':
                    $pf = new PF();
                    $pf->fill($data['pf']);
                    $pf->save();
                    break;

                case 'other':
                    $other = new Other();
                    $other->fill($data['other']);
                    $other->save();
                    break;

                default:

            }

            $this->saveDocuments($data);


            /* $obj = $this->getModelByInvestmentType($investment->investment_type);

            $data = $obj::where('investment_id', $investment->investment_id)->firstOrFail();*/
            $data = $this->getDataByInvestmentType($investment->investment_type)->where('investment_id', $investment->investment_id)->first();


            return $data;
        }

        public function update(int $investment_id, array $data)
        {
            $investment = Investment::findOrFail($investment_id);
            $investment->fill($data);
            $investment->save();

            $obj = $this->getModelByInvestmentType($investment->investment_type);
            $inner = $obj::where('investment_id', $investment->investment_id)->firstOrFail();
            $inner->fill($data[$investment->investment_type]);
            $inner->save();

            $this->saveMode($data);

            $this->saveNominee($data);

            $this->saveCorporateCertificates($data);

            $this->saveDocuments($data);

            $data = $this->getDataByInvestmentType($investment->investment_type)->where('investment_id', $investment->investment_id)->first();


            return $data;
        }

        private function saveDocuments(array $data)
        {
            if(!empty($data['image']))
            {
                foreach($data['image'] as $key=>$file)
                {
                    $this->_documentService->addDocument([
                        'investment_id' =>  $data['investment_id'],
                        'type' => DocumentService::TYPE_OTHER,
                        'title' => $data['file_titles'][$key] ? $data['file_titles'][$key] : $file->getClientOriginalName(),
                        'owner_id' => $data['owner_id'],
                        'epilouge' => $data['epilouge'],
                        'created_by' => $data['created_by'],
                        'updated_by' => $data['updated_by'],
                        'file' => $file,
                    ]);
                }
            }

            if(!empty($data['documents']))
            {
                foreach ($data['documents'] as $document)
                {
                    $doc    =   Document::findOrFail($document['document_id']);
                    $doc->fill($document);
                    $doc->save();
                }
            }

            if(!empty($data['delete_documents']))
            {
                //Document::whereIn('document_id', $data['delete_documents'])->delete();
                foreach($data['delete_documents'] as $document_id)
                {
                    $this->_documentService->deleteDocument($document_id);
                }
            }
        }

        private function saveCorporateCertificates(array $data)
        {
            if(!empty($data['certificates']))
            {
                $certificate = isset($data['certificates']['certificate_id']) ? CorporateCertificate::findOrFail($data['certificates']['certificate_id']) : new CorporateCertificate();
                $data['certificates']['amount'] = $data['certificates']['amount']==''? 0 : $data['certificates']['amount'];
                $certificate->fill($data['certificates']);
                $certificate->investment_id = $data['investment_id'];
                $certificate->save();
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