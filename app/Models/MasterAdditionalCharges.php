<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterAdditionalCharges extends Model
{
    protected $fillable = [
        'id',
        'charge_name',
        'default_value',
        'tax_id',
        'group_id',
        'hsn_sac',
        'status',
        'del_status',
        'created_at',
        'updated_at',
        'created_by',
    ];

    public function tax()
    {
        return $this->belongsTo(MasterTaxModel::class);
    }

    public function group()
    {
        return $this->belongsTo(MasterAccountGroup::class, 'group_id');
    }
}
