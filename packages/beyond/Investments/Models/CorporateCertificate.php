<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class CorporateCertificate extends Model
{
    protected $table = 'investments_corporate_certificates';
    protected $primaryKey = 'certificate_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'certificate_number', 'amount'];
}