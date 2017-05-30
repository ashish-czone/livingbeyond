<?php
    namespace Beyond\Consultants\Services;

    use Beyond\Consultants\Models\Consultant;

    class ConsultantService
    {
        const TYPE_LAWYER  =   'lawyer';
        const TYPE_CHARTERED_ACCOUNTANT    =   'chartered_accountant';
        const TYPE_FINANCIAL_ADVISOR   =   'financial_advisor';
        const TYPE_INVESTMENT_ADVISOR  =   'investment_advisor';
    	const TYPE_INSURANCE_ADVISOR    =   'insurance_advisor';
    	const TYPE_RELATIONSHIP_MANAGER =   'relationship_manager';
        const TYPE_SHARE_BROKER         =   'share_broker';
        const TYPE_OTHER                =   'other';

        public function getServiceProviderTypes()
        {
            return[
                self::TYPE_LAWYER  =>  'Lawyer',
                self::TYPE_CHARTERED_ACCOUNTANT =>  'Chartered Accountant',
                self::TYPE_FINANCIAL_ADVISOR    =>  'Financial Advisor',
                self::TYPE_INVESTMENT_ADVISOR    =>  'Investment Advisor',
                self::TYPE_INSURANCE_ADVISOR     => 'Insurance Advisor',
                self::TYPE_RELATIONSHIP_MANAGER =>  'Relationship Manager',
                self::TYPE_SHARE_BROKER =>  'Share Broker',
                self::TYPE_OTHER        =>  'Others'
            ];
        }

        public function getBSectionById($consultant_id)
        {
            return Consultant::findOrFail($consultant_id);
        }

        public function getBSectionByUserId($user_id)
        {
            return Consultant::where('user_id', $user_id)
                                ->orderBy('updated_at', 'desc')
                                ->get();
        }

        public function getBSectionByUserIdWithPagination($user_id)
        {
            return Consultant::where('user_id', $user_id)->orderBy('consultants.updated_at','desc')->paginate();
        }

        public function save(array $data)
        {
            $bSection = new Consultant();
            $bSection->fill($data);
            $bSection->save();
            return $bSection;
        }

        public function update($consultant_id, array $data)
        {
            $bSection = Consultant::findOrFail($consultant_id);
            $bSection->update($data);
            return $bSection;
        }

        public function delete($consultant_id)
        {
            return Consultant::findOrFail($consultant_id)->delete();
        }
    }
