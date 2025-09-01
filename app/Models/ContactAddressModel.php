<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactAddressModel extends Model
{
    use HasFactory;

    protected $table = 'contact_addresses'; 
    protected $fillable = [
        'id',
        'contact_id',
        'gst_type',
        'gstin',
        'contact_first_name',
        'contact_last_name',
        'contact_company_name',
        'contact_mobile_no',
        'contact_email',
        'address_line1',
        'address_line2',
        'country',
        'state',
        'city',
        'pincode',
        'status',
        'del_status',
        'created_at',
        'updated_at',
    ];

    // Relationship (optional): if contact_id relates to contacts table
    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }
}
