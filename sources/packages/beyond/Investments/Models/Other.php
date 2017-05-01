<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class Other extends Model
{
    protected $table = 'investments_others';
    protected $primaryKey = 'other_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'investor_name', 'type_of_investment', 'document_number', 'amount', 'date_of_maturity'];

    public function setDateOfMaturityAttribute($value)
    {
        $this->attributes['date_of_maturity']   =   trim($value)==""?NULL:$value;
    }
}