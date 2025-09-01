<?php

namespace App\Exports;

use App\Models\ContactModel;
use Maatwebsite\Excel\Concerns\FromCollection;

class ContactExport implements FromCollection
{
    public function collection()
    {
        return ContactModel::where('del_status', 0)->get();
    }
}

