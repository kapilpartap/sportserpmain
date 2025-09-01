<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterTaxModel extends Model
{
    use HasFactory;

    protected $table = 'master_taxes';

    protected $fillable = ['id','name', 'rate', 'status', 'created_at', 'del_status','updated_at','created_by'];

    public $timestamps = true; 
}