<?php

namespace App\Http\Controllers;

use App\Models\ContactModel;
use App\Models\ContactAddressModel;
use App\Models\MasterMembership;
use App\Models\ProductVariantModel;
use App\Models\MasterAdditionalCharges;
use App\Models\MasterTaxModel;
use App\Models\MasterAccountGroup;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;


class POSController extends Controller
{
    // UID generator
    private function generateUid($length = 10)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $uid = '';
        for ($i = 0; $i < $length; $i++) {
            $uid .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $uid;
    }

    //Pos New order
    public function create(Request $request)
    {
        $groups=MasterAccountGroup::where('del_status',0)->get();
        $tax=MasterTaxModel::where('del_status',0)->get();
        $charges=MasterAdditionalCharges::where('del_status',0)->get();
        $memberships = MasterMembership::where('del_status', 0)->get();
        $variants = ProductVariantModel::where('del_status', 0)->get();
        $categories = DB::table('categories')->select('id', 'category_name')->get();

        $selectedCategory = $request->input('category');
        $products = [];
    
        if ($selectedCategory) {
            $products = DB::table('products')
                ->join('product_variants', 'products.id', '=', 'product_variants.product_id')
                ->where('products.category', $selectedCategory)
                ->select('products.print_name', 'product_variants.mrp')
                ->get();
        }
            // return view('POS_neworder', compact('memberships','variants','charges','tax','groups', 'categories','selectedCategory','products'));
            return view('test4', compact('memberships','variants','charges','tax','groups', 'categories','selectedCategory','products'));
    }
    
    public function pos_store(Request $request){
         dd($request);
    }

    //Pos Order List
    public function index()
    {
        return view('orderlistpage');
    }

    //Search From Contact PAGE
    // public function search(Request $request)
    // {
    //     $term = $request->q;
 
    //     $results = ContactModel::where('contact_type', 1)
    //         ->where('del_status', 0)
    //         ->where(function ($query) use ($term) {
    //         $query->where('first_name', 'like', "%{$term}%")
    //             ->orWhere('last_name', 'like', "%{$term}%")
    //             ->orWhere('mobile_no', 'like', "%{$term}%")
    //             ->orWhere('company_name', 'like', "%{$term}%");
    //     })
    //         ->take(10)
    //         ->get();

    //     if($results)
    //     {
    //     return response()->json($results);
    //     }
    //     else {
    //         return response()->json(['message' => 'No matching contact found.'], 404);
    //     }
    // }
public function search(Request $request)
{
    $term = $request->q;

    $results = ContactModel::where('contact_type', 1)
        ->where('status', 1) 
        ->where('del_status', 0)
        ->where(function ($query) use ($term) {
            $query->where('first_name', 'like', "%{$term}%")
                ->orWhere('last_name', 'like', "%{$term}%")
                ->orWhere('mobile_no', 'like', "%{$term}%")
                ->orWhere('company_name', 'like', "%{$term}%");
        })
        ->take(10)
        ->get();

    if ($results->isNotEmpty()) {   
        return response()->json($results);
    } else {
        return response()->json(['message' => 'No matching contact found.'], 404);
    }
}

    //Store Contacts
    // public function storecontact(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'mobile' => 'required|digits:10|unique:contacts,mobile_no',
    //         'email' => 'nullable|email',
    //         'gst_type' => 'required|string',
    //         'gstin' => 'nullable|string|max:20',
    //         'dob' => 'nullable|date',
    //         'anniversary' => 'nullable|date',
    //         'whatsapp' => 'nullable|digits:10',
    //         'country' => 'nullable|string',
    //         'state' => 'nullable|string',
    //         'city' => 'nullable|string',
    //         'address1' => 'nullable|string|max:255',
    //         'pincode' => 'nullable|string|max:10',
    //     ]);

    //     // Save to contacts
    //     $contact = new ContactModel();
    //     $contact->uid = $this->generateUid();
    //     $contact->first_name = $request->name;
    //     $contact->mobile_no = $request->mobile;
    //     $contact->email = $request->email;
    //     $contact->dob = $request->dob;
    //     $contact->anniversary_date = $request->anniversary;
    //     $contact->whatsapp_no = $request->whatsapp;
    //     $contact->save();

    //     // Save to contact_addresses
    //     $address = new ContactAddressModel();
    //     $address->uid = $this->generateUid();
    //     $address->contact_id = $contact->id;
    //     $address->gst_type = $request->gst_type;
    //     $address->gstin = $request->gstin;
    //     $address->country = $request->country;
    //     $address->state = $request->state;
    //     $address->city = $request->city;
    //     $address->address_line1 = $request->address1;
    //     $address->pincode = $request->pincode;
    //     $address->save();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Customer added successfully.',
    //         'contact_id' => $contact->id,
    //         'contact_name' => $contact->first_name
    //     ]);
    // }
public function storecontact(Request $request)
{
    $request->validate([
        'name'      => 'required|string|max:255',
        'mobile'    => 'required|digits:10|unique:contacts,mobile_no',
        'email'     => 'nullable|email',
        'gst_type'  => 'nullable|string',
        'gstin'     => 'nullable|string|max:20',
        'dob'       => 'nullable|date',
        'anniversary' => 'nullable|date',
        'whatsapp'  => 'nullable|digits:10',
        'country'   => 'nullable|string',
        'state'     => 'nullable|string',
        'city'      => 'nullable|string',
        'address1'  => 'nullable|string|max:255',
        'pincode'   => 'nullable|string|max:10',
    ]);

    // Save to contacts
    $contact = new ContactModel();
    $contact->uid = $this->generateUid();
    $contact->first_name = $request->name;         // ✅ matches DB
    $contact->mobile_no = $request->mobile;        // ✅ matches DB
    $contact->email = $request->email;
    $contact->dob = $request->dob;
    $contact->anniversary_date = $request->anniversary;
    $contact->whatsapp_no = $request->whatsapp;
    $contact->contact_type = 1; 
    $contact->status = 1;
    $contact->del_status = 0;
    $contact->save();

    // Save to contact_addresses
    $address = new ContactAddressModel();
    $address->contact_id = $contact->id;
    $address->gst_type = $request->gst_type;
    $address->gstin = $request->gstin;
    $address->contact_first_name = $request->name; // optional, to keep synced
    $address->contact_mobile_no = $request->mobile;
    $address->contact_email = $request->email;
    $address->address_line1 = $request->address1;  // ✅ matches DB
    $address->country = $request->country;
    $address->state = $request->state;
    $address->city = $request->city;
    $address->pincode = $request->pincode;
    $address->status = 1;
    $address->del_status = 0;
    $address->save();

    return response()->json([
        'success' => true,
        'redirect' => route('contactpage')  // send redirect URL
    ]);
}

    //Search Page for AdditionalCharges
    public function searchcharges(Request $request)
    {
        $query = $request->get('q');
        $results = MasterAdditionalCharges::where('charge_name', 'like', '%' . $query . '%')
            ->select('id', 'charge_name as name', 'default_value', 'tax_id', 'group_id')
            ->where('del_status',0)
            ->get();
    
            if($results)
            {
              return response()->json($results);
            }
            else {
                return response()->json(['message' => 'No matching charges found.'], 404);
            }
    }



}
