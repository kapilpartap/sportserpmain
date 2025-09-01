<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchModel extends Model
{
    use HasFactory;

    protected $table = 'branches';

    protected $fillable = [
        'id',
        'uid',
        'admin_id',
        'outlet_type',
        'name',
        'display_name',
        'contact_name',
        'mobile_no',
        'telephone',
        'email',
        'username',
        'password',
        'year_interval',
        'gst_type',
        'gstin',
        'pan_no',
        'tan_no',
        'website',
        'has_fssai',
        'fssai_no',
        'address',
        'country',
        'state',
        'city',
        'postal_code',
        'latitude',
        'longitude',
        'opening_time',
        'closing_time',
        'ifsc',
        'bank_name',
        'branch_name',
        'account_no',
        'account_holder',
        'swift_code',
        'outlet_size',
        'status',       // 1 = active, 0 = inactive
        'del_status',   // 0 = exists, 1 = soft-deleted
        'created_at',
        'updated_at',
    ];
}
