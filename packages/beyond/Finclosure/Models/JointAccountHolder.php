<?php
namespace Beyond\Finclosure\Models;

use Illuminate\Database\Eloquent\Model;

class JointAccountHolder extends Model
{
    protected $table = 'joint_account_holders';
    protected $primaryKey = 'joint_account_id';
    public $timestamps = false;
    protected $fillable = ['financial_account_id', 'name'];
}