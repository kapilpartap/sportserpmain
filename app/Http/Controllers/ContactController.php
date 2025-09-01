<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Models\ContactModel;

use App\Models\ContactAddressModel;

use Illuminate\Support\Str;

use Carbon\Carbon;

use Maatwebsite\Excel\Facades\Excel;

use App\Exports\ContactExport;

use App\Models\MasterAccountGroup;

use App\Models\MasterPaymentTerms;



class ContactController extends Controller

{
    
    //Generate Unique id 
    private function generateUid($length = 10)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $uid = '';
        for ($i = 0; $i < $length; $i++) {
            $uid .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $uid;
    }

// View Contact Page

    // public function viewcontacts()

    // {

    // $results = DB::table('contacts')

    // ->join('contact_addresses', 'contacts.id', '=', 'contact_addresses.contact_id')

    // ->where('contacts.del_status', 0)

    // ->where('contact_addresses.del_status', 0)

    // ->select(

    //     'contacts.id',

    //     'contacts.first_name',

    //     'contacts.last_name',

    //     'contacts.mobile_no',

    //     'contacts.email',

    //     'contacts.whatsapp_no',

    //     'contact_addresses.gstin',

    //     'contacts.company_name',

    //     'contact_addresses.status as mobilenostatus',

    //     'contacts.status',

    //     'contacts.telephone_no',

    //     'contact_addresses.gst_type',

    //     'contacts.pan_no',

    //     'contacts.contact_type',

    //     'contact_addresses.address_line1',

    //     'contact_addresses.address_line2',

    //     'contact_addresses.pincode',

    //     'contacts.dob',

    //     'contact_addresses.city',

    //     'contact_addresses.state',

    //     'contact_addresses.country',

    //     'contacts.membership',

    //     'contacts.business_type'

    // )

    // ->get();



    //     return view('contact',compact('results')); 

    // }

public function viewcontactstest(Request $request)
{
    $query = DB::table('contacts')
        ->leftJoin('contact_addresses', 'contacts.id', '=', 'contact_addresses.contact_id')
        ->where('contacts.del_status', 0)
        ->where(function ($q) {
            $q->whereNull('contact_addresses.del_status')
              ->orWhere('contact_addresses.del_status', 0);
        });

    // Default to Customer (1) if no type passed
    $type = $request->get('type', '1');
    if (in_array($type, ['1', '2', '3'])) {
        $query->where('contacts.contact_type', $type);
    }

    $results = $query->select(
        'contacts.id',
        'contacts.first_name',
        'contacts.last_name',
        'contacts.mobile_no',
        'contacts.email',
        'contacts.whatsapp_no',
        'contact_addresses.gstin',
        'contacts.company_name',
        'contact_addresses.status as mobilenostatus',
        'contacts.status',
        'contacts.telephone_no',
        'contact_addresses.gst_type',
        'contacts.pan_no',
        'contacts.contact_type',
        'contact_addresses.address_line1',
        'contact_addresses.address_line2',
        'contact_addresses.pincode',
        'contacts.dob',
        'contact_addresses.city',
        'contact_addresses.state',
        'contact_addresses.country',
        'contacts.membership',
        'contacts.business_type'
    )
    ->distinct() // ensures unique contacts
    ->get();

    // AJAX request returns only table rows
    if ($request->ajax()) {
        return view('contact_rows', compact('results'))->render();
    }

    // Initial page load
    return view('contact', compact('results'));
        // return view('test', compact('results'));

}

public function viewcontacts(Request $request)
{
    // Subquery: get the latest address id for each contact
    $latestAddress = DB::table('contact_addresses as ca1')
        ->select('ca1.id')
        ->whereColumn('ca1.contact_id', 'contacts.id')
        ->where('ca1.del_status', 0)
        ->orderByDesc('ca1.id') // or 'created_at' if you prefer
        ->limit(1);

    $query = DB::table('contacts')
        ->leftJoin('contact_addresses', 'contact_addresses.id', '=', DB::raw("({$latestAddress->toSql()})"))
        ->mergeBindings($latestAddress) // very important for bindings from subquery
        ->where('contacts.del_status', 0);

    // Default to Customer (1) if no type passed
    $type = $request->get('type', '1');
    if (in_array($type, ['1', '2', '3'])) {
        $query->where('contacts.contact_type', $type);
    }

    $results = $query->select(
        'contacts.id',
        'contacts.first_name',
        'contacts.last_name',
        'contacts.mobile_no',
        'contacts.email',
        'contacts.whatsapp_no',
        'contact_addresses.gstin',
        'contacts.company_name',
        'contact_addresses.status as mobilenostatus',
        'contacts.status',
        'contacts.telephone_no',
        'contact_addresses.gst_type',
        'contacts.pan_no',
        'contacts.contact_type',
        'contact_addresses.address_line1',
        'contact_addresses.address_line2',
        'contact_addresses.pincode',
        'contacts.dob',
        'contact_addresses.city',
        'contact_addresses.state',
        'contact_addresses.country',
        'contacts.membership',
        'contacts.business_type'
    )
    ->orderBy('contacts.id', 'desc') 
    ->get();

    // AJAX request returns only table rows
    if ($request->ajax()) {
        return view('contact_rows', compact('results'))->render();
    }

    // Initial page load
    return view('contact', compact('results'));
}


    //Create Contact Page

    public function create()

    {

        $accountGroups = MasterAccountGroup::where('del_status',0)->get();

        $paymentTerms = MasterPaymentTerms::where('del_status',0)->get();

        return view('contact_create',compact('accountGroups','paymentTerms'));

    }



    //Store Contact Page

public function store(Request $request)
{

    try {

   
        $validated = $request->validate([

            'first_name'       => 'required|string|max:255',

            'last_name'        => 'nullable|string|max:255',

        ]);

        // Insert contact

        $contactId = DB::table('contacts')->insertGetId([

            'uid' => $this->generateUid(),

            'contact_type' => $request->contactType,

            'account_group' => $request->account_group_id,

            'first_name' => $request->first_name,

            'last_name' => $request->last_name,

            'company_name' => $request->company_name,

            'code' => $request->code,

            'email' => $request->email,

            'mobile_no' => $request->mobile_no,

            'pan_no' => $request->pan_no,

            'telephone_no' => $request->telephone_no,

            'remarks' => $request->remarks,

            'payment_mode' => $request->payment_mode,

            'payment_term' => $request->payment_term,

            'opening_balance_debit' => $request->opening_balance_debit,

            'opening_balance_credit' => $request->opening_balance_credit,

            'whatsapp_no' => $request->whatsapp_no,

            'dob' => $request->dob,

            'anniversary_date' => $request->anniversary,

           'membership' => $request->filled('membership') ? (int) $request->membership : null,

            'business_type' => $request->type,

            'created_at' => now(),

            'updated_at' => now(),

        ]);


        $addresses = [];

        $count = count($request->input('gstin', []));



        for ($i = 0; $i < $count; $i++) {

            $addresses[] = [

                'contact_id'            => $contactId,

                'gst_type'              => $request->gst_type[$i] ?? null,

                'gstin'                 => $request->gstin[$i] ?? null,

                'contact_first_name'    => $request->contact_first_name[$i] ?? null,

                'contact_last_name'     => $request->contact_last_name[$i] ?? null,

                'contact_company_name'  => $request->contact_company_name[$i] ?? null,

                'contact_mobile_no'     => $request->contact_mobile_no[$i] ?? null,

                'contact_email'         => $request->contact_email[$i] ?? null,

                'address_line1'         => $request->address_line1[$i] ?? null,

                'address_line2'         => $request->address_line2[$i] ?? null,

                'country'               => $request->country[$i] ?? null,

                'state'                 => $request->state[$i] ?? null,

                'city'                  => $request->city[$i] ?? null,

                'pincode'               => $request->pincode[$i] ?? null,

                'created_at'            => now(),

                'updated_at'            => now(),

            ];

        }

 
        // Insert all addresses at once

        DB::table('contact_addresses')->insert($addresses);

        return redirect()->route('contact_view', ['id' => $contactId])->with('success', 'Contact with addresses created successfully.');

    } catch (\Exception $e) {
           dd($e->getMessage());

        return redirect()->back()->withInput()->with('error', $e->getMessage());

    }

}
public function storeSupplier(Request $request)
{
 
    try {
// \Log::info('Form submitted', $request->all());
// dd('Form submitted', $request->all());

        // Validate primary contact fields

        $validated = $request->validate([


            'first_name'       => 'required|string|max:255',

            'last_name'        => 'nullable|string|max:255',

        ]);

//   \Log::info('Validation passed');

        // Insert contact

        $contactId = DB::table('contacts')->insertGetId([

            'uid' => $this->generateUid(),

            'contact_type' => $request->contactType,

            'account_group' => $request->account_group_id,

            'first_name' => $request->first_name,

            'last_name' => $request->last_name,

            'company_name' => $request->company_name,

            'code' => $request->code,

            'email' => $request->email,

            'mobile_no' => $request->mobile_no,

            'pan_no' => $request->pan_no,

            'telephone_no' => $request->telephone_no,

            'remarks' => $request->remarks,

            'payment_mode' => $request->payment_mode,

            'payment_term' => $request->payment_term,

            'opening_balance_debit' => $request->opening_balance_debit,

            'opening_balance_credit' => $request->opening_balance_credit,

            'whatsapp_no' => $request->whatsapp_no,

            'dob' => $request->dob,

            'anniversary_date' => $request->anniversary,

           'membership' => $request->filled('membership') ? (int) $request->membership : null,

            'business_type' => $request->type,

            'created_at' => now(),

            'updated_at' => now(),

        ]);

//   \Log::info('Saving contact', $contact->toArray());

        // Prepare multiple addresses

        $addresses = [];

        $count = count($request->input('gstin', []));



        for ($i = 0; $i < $count; $i++) {

            $addresses[] = [

                'contact_id'            => $contactId,

                'gst_type'              => $request->gst_type[$i] ?? null,

                'gstin'                 => $request->gstin[$i] ?? null,

                'contact_first_name'    => $request->contact_first_name[$i] ?? null,

                'contact_last_name'     => $request->contact_last_name[$i] ?? null,

                'contact_company_name'  => $request->contact_company_name[$i] ?? null,

                'contact_mobile_no'     => $request->contact_mobile_no[$i] ?? null,

                'contact_email'         => $request->contact_email[$i] ?? null,

                'address_line1'         => $request->address_line1[$i] ?? null,

                'address_line2'         => $request->address_line2[$i] ?? null,

                'country'               => $request->country[$i] ?? null,

                'state'                 => $request->state[$i] ?? null,

                'city'                  => $request->city[$i] ?? null,

                'pincode'               => $request->pincode[$i] ?? null,

                'created_at'            => now(),

                'updated_at'            => now(),

            ];

        }

 
        // Insert all addresses at once

        DB::table('contact_addresses')->insert($addresses);



        return redirect()->route('purchase_order_create')->with('success', 'supplier created successfully.');

    } catch (\Exception $e) {

        return redirect()->back()->withInput()->with('error', $e->getMessage());

    }

}


// Delete contact

    public function destroy(Request $request)
    {
          $result=  DB::table('contacts')->where('id', $request->id)->update([
                'del_status' => 1,
            ]);
    
           $res =  DB::table('contact_addresses')->where('contact_id', $request->id)->update([
                'del_status' => 1,
            ]);
    
            if($result && $res){
                return response()->json(['success' => true, 'mssg' => 'Contact Deleted Successfully !']);
            }else{
                return response()->json(['error' => true, 'mssg' => 'Something Went Wrong!']);
            }
    }

    public function activate(Request $request)
    {
       
       $result=  DB::table('contacts')->where('id', $request->id)->update(['status' => 1 ]);
        if($result){
            return response()->json(['success' => true, 'mssg' => 'Contact activated Successfully !']);
        }else{
            return response()->json(['error' => true, 'mssg' => 'Something Went Wrong!']);
        }
            
    }
    
    public function deactivate(Request $request)
    {
       
       $result=  DB::table('contacts')->where('id', $request->id)->update(['status' => 0 ]);
        if($result){
            return response()->json(['success' => true, 'mssg' => 'Contact Deactivated Successfully !']);
        }else{
            return response()->json(['error' => true, 'mssg' => 'Something Went Wrong!']);
        }
            
    }



//Edit Contact

public function edit($id)

{

    $contact = DB::table('contacts')->where('id', $id)->where('del_status', 0)->first();

    $addresses = DB::table('contact_addresses')

        ->where('contact_id', $id)

        ->where('del_status', 0)

        ->get();

    return view('contact_edit', compact('contact', 'addresses'));

}

//Update Contact 

public function update(Request $request, $id)

{

    try {

        // 1. Validate incoming request

        $validated = $request->validate([

            'contactType'            => 'required|string',

            'account_group_id'          => 'nullable|integer|exists:master_account_group,id',

            'first_name'             => 'required|string|max:255',

            'last_name'              => 'nullable|string|max:255',

            'company_name'           => 'nullable|string|max:255',

            'code'                   => 'nullable|string|max:50',

            'email'                  => 'nullable|email|max:255',

            'mobile_no'              => 'nullable|string|digits:10',

            'pan_no'                 => 'nullable|string|digits:12',

            'telephone_no'           => 'nullable|string|max:20',

            'remarks'                => 'nullable|string|max:255',

            'payment_mode'           => 'nullable|integer|in:1,2,3',

            'payment_term'           => 'nullable|integer|exists:master_payment_terms,id',

            'opening_balance_debit' => 'nullable|numeric',

            'opening_balance_credit'=> 'nullable|numeric',

            'whatsapp_no'            => 'nullable|string|digits:10',

            'dob'                    => 'nullable|date',

            'anniversary'            => 'nullable|date',

            'membership'             => 'nullable|integer|in:1,2,3',

            'type'                   => 'nullable|integer|in:1,2,3,4',

           

        ]);



        // 2. Update the contact

        DB::table('contacts')->where('id', $id)->update([

            'contact_type'            => $request->contactType,

            'account_group'           => $request->account_group_id,

            'first_name'              => $request->first_name,

            'last_name'               => $request->last_name,

            'company_name'            => $request->company_name,

            'code'                    => $request->code,

            'email'                   => $request->email,

            'mobile_no'               => $request->mobile_no,

            'pan_no'                  => $request->pan_no,

            'telephone_no'            => $request->telephone_no,

            'remarks'                 => $request->remarks,

            'payment_mode'            => $request->payment_mode,

            'payment_term'            => $request->payment_term,

            'opening_balance_debit'   => $request->opening_balance_debit,

            'opening_balance_credit'  => $request->opening_balance_credit,

            'whatsapp_no'             => $request->whatsapp_no,

            'dob'                     => $request->dob,

            'anniversary_date'        => $request->anniversary,

            'membership'              => $request->membership,

            'business_type'           => $request->type,

            'updated_at'              => now(),

        ]);



        // 3. Delete existing addresses

        DB::table('contact_addresses')->where('contact_id', $id)->delete();



        // 4. Prepare new addresses

        $addresses = [];

        $count = count($request->input('gstin', []));

        for ($i = 0; $i < $count; $i++) {

            $addresses[] = [

                'contact_id'            => $id,

                'gst_type'              => $request->gst_type[$i] ?? null,

                'gstin'                 => $request->gstin[$i] ?? null,

                'contact_first_name'    => $request->contact_first_name[$i] ?? null,

                'contact_last_name'     => $request->contact_last_name[$i] ?? null,

                'contact_company_name'  => $request->contact_company_name[$i] ?? null,

                'contact_mobile_no'     => $request->contact_mobile_no[$i] ?? null,

                'contact_email'         => $request->contact_email[$i] ?? null,

                'address_line1'         => $request->address_line1[$i] ?? null,

                'address_line2'         => $request->address_line2[$i] ?? null,

                'country'               => $request->country[$i] ?? null,

                'state'                 => $request->state[$i] ?? null,

                'city'                  => $request->city[$i] ?? null,

                'pincode'               => $request->pincode[$i] ?? null,

                'created_at'            => now(),

                'updated_at'            => now(),

            ];

        }



        // 5. Insert new addresses

        if (!empty($addresses)) {

            DB::table('contact_addresses')->insert($addresses);

        }



        return redirect()->route('contactpage')->with('success', 'Contact and addresses updated successfully.');



    } catch (\Exception $e) {

        return redirect()->back()->withInput()->with('error', $e->getMessage());

    }

}





//View Contact

public function viewdetail($id)

{

    $contact = DB::table('contacts')->where('id', $id)->where('del_status', 0)->first();

    $addresses = DB::table('contact_addresses')

        ->where('contact_id', $id)

        ->where('del_status', 0)

        ->get();

    return view('contact_viewdetail', compact('contact', 'addresses'));

}  



//import any database

public function import(Request $request)

{

    if ($request->hasFile('file')) {

        $file = $request->file('file');



        // Process file here (validate, read, store)

        // Example: Log or move file

        $file->move(public_path('uploads'), $file->getClientOriginalName());



        return response()->json(['success' => true]);

    }



    return response()->json(['success' => false, 'message' => 'No file uploaded.']);

}


}

