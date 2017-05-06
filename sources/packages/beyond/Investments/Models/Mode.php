<?php
    namespace Beyond\Investments\Models;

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

    }