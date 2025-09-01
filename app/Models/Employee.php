<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'id',
        'unique_id', 'branch_id', 'name', 'mobile_no', 'email', 'pan_no',
        'is_manager','is_delivery_user','is_salary_account', 'user_type', 'address', 'country', 'state', 'city', 'zip_code',
        'bank_name', 'branch_name', 'account_no', 'ifsc_code', 'account_holder_name',
        'swift_code', 'wages', 'commission_percent', 'extra_wages', 'target',
        'status', 'del_status',
        'created_at','updated_at',
    ];
}
