<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterMembership extends Model
{
    protected $table = 'master_membership_list';

    protected $fillable = [
        'id',
        'membership_name',
        'membership_day',
        'membership_amount',
        'created_by',
        'status',
        'del_status',
        'created_at',
        'updated_at',

    ];
}
