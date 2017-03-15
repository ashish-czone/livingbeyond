<?php
namespace Beyond\Finclosure\Models;

use Illuminate\Database\Eloquent\Model;

class DematAccount extends Model
{
    protected $table = 'demat_accounts';
    protected $primaryKey = 'demat_account_id';
    public $timestamps = false;
    protected $fillable = ['financial_account_id', 'depository', 'depository_participant', 'depository_participant_id'];
}