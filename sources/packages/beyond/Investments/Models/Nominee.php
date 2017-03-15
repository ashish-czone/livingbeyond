<?php
namespace Beyond\Investments\Models;

use Illuminate\Database\Eloquent\Model;

class Nominee extends Model
{
    protected $table = 'investments_nominees';
    protected $primaryKey = 'investment_nominee_id';
    public $timestamps = false;
    protected $fillable = ['investment_id', 'name'];
}