<?php
namespace Beyond\Finclosure\Models;

use Illuminate\Database\Eloquent\Model;

class Nominee extends Model
{
    protected $table = 'nominees';
    protected $primaryKey = 'nominee_id';
    public $timestamps = false;
    protected $fillable = ['financial_account_id', 'name'];
}