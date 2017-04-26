<?php
namespace Beyond\Finclosure\Models;

use Illuminate\Database\Eloquent\Model;

class Locker extends Model
{
    protected $table = 'lockers';
    protected $primaryKey = 'locker_id';
    public $timestamps = false;
    protected $fillable = ['financial_account_id', 'bank_locker_agency', 'address', 'city', 'state', 'pin'];
}