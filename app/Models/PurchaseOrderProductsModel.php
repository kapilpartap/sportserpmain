<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PurchaseOrderProductsModel extends Model
{
    use HasFactory;

    protected $table = 'po_products';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'id',
        'po_id',
        'p_id',
        'qty',
        'unit_cost',
        'tax',
        'landing_cost',
        'margin',
        'total',
        'del_status',
        'created_at',
        'updated_at',
    ];

}
