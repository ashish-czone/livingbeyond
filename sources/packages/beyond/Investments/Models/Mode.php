<?php
    namespace Beyond\Investments\Models;

    use Beyond\Consultants\Models\Consultant;
    use Illuminate\Database\Eloquent\Model;
    use Beyond\Finclosure\Models\FinancialAccount;

    class Mode extends Model
    {
        protected $table = 'investments_modes';
        protected $primaryKey = 'mode_id';
        public $timestamps = false;
        public $fillable = ['investment_id', 'financial_account', 'consultant', 'stored_other', 'mode_type', 'online_account_type', 'physical_account_type'];

        public function setFinancialAccountAttribute($value){
            return $this->attributes['financial_account']   =   trim($value)=="" ? NULL : $value;
        }

        public function setConsultantAttribute($value){
            return $this->attributes['consultant']   =   trim($value)=="" ? NULL : $value;
        }

        public function consultant()
        {
            $this->hasOne(Consultant::class, 'consultant_id', 'consultant');
        }

        public function financial_account()
        {
            $this->hasOne(FinancialAccount::class, 'financial_account_id', 'financial_account');
        }

    }