<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPaymentTerms extends Model
{
    use HasFactory;

    protected $table = 'master_payment_terms'; 

    protected $fillable = [
        'id',
        'payment_term',
        'payment_term_day',
        'create_branch_id',
        'status',      // 1 = Active, 0 = Inactive
        'del_status',  // 0 = Exist, 1 = Deleted
        'created_at',
        'updated_at',
        'created_by',
    ];
}
