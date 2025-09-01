<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactModel extends Model
{
    use HasFactory;

    protected $table = 'contacts'; 

    protected $fillable = [
        'id',
        'uid',
        'branch_id',
        'contact_type',
        'account_group',
        'first_name',
        'last_name',
        'company_name',
        'code',
        'email',
        'mobile_no',
        'pan_no',
        'telephone_no',
        'remarks',
        'payment_mode',
        'payment_term',
        'opening_balance_debit',
        'opening_balance_credit',
        'whatsapp_no',
        'dob',
        'anniversary_date',
        'membership',
        'business_type',
        'status',
        'del_status',
        'created_at',
        'updated_at',
    ]; 
}
