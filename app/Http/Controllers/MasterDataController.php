<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterAccountGroup;
use App\Models\MasterPaymentTerms;
use App\Models\MasterEmployeeType;
use App\Models\MasterTaxModel;
use App\Models\MasterAdditionalCharges;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;



 class MasterDataController extends Controller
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

//Account Groups
    public function accountgroups()
    {
      $accountGroups = MasterAccountGroup::where('del_status', 0)->get();
     return view('masteraccountgroups', compact('accountGroups'));
    }
//Store AccountGroup
  public function storeaccountgroups(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        
    ]);

    $result=MasterAccountGroup::create([
        'title' => $request->title,
        'created_by'        => Auth::user()->name ?? 'Null',
    ]);
 if($result)
 {
    return redirect()->back()->with('success', 'Account group added successfully.');
 }
 else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}

//Update AccountGroup
public function updateaccountgroups(Request $request, $id)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'status' => 'required|in:0,1',
    ]);

   $result= MasterAccountGroup::findOrFail($id)->update($validated);

   if($result)
   {
    return redirect()->back()->with('success', 'Updated successfully!');
   }
   else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}

//DestroyAccountGroup
public function destroyaccountgroups($id)
{
   $result= MasterAccountGroup::where('id', $id)->update(['del_status' => 1]);

   if($result)
   {
     return redirect()->route('accountgroups')->with('success', 'Account Groups deleted successfully.');
   }
   else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}


//Payment Terms
    public function paymentterms()
    {
         $paymentterms = MasterPaymentTerms::where('del_status', 0)->get();
         return view('masterpaymentterms', compact('paymentterms'));
    }

    //Store PyamentTerm
     public function storepaymentterms(Request $request)
    {
        $request->validate([
            'payment_term' => 'required|string|max:255',
            'payment_term_day' => 'required|string|max:255',
           
        ]);

        $term= MasterPaymentTerms::create([
            'uid' => $this->generateUid(),
            'payment_term' => $request->payment_term,
            'payment_term_day' => $request->payment_term_day,
            'created_by'        => Auth::user()->name ?? 'Null',
        ]);

         if($term)
 {
    return redirect()->back()->with('success', 'PaymentTerms added successfully.');
 }
 else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
    }

//Destroy PaymentTerm
    public function destroypaymentterms($id)
{
    $result=MasterPaymentTerms::where('id', $id)->update(['del_status' => 1]);

    if($result)
    {
   return redirect()->route('paymentterms')->with('success', 'payment  term deleted successfully.');
    }
}

//Update PaymentTerm
public function updatepaymentterms(Request $request, $id)
{
    $request->validate([
        'payment_term' => 'required|string|max:255',
        'payment_term_day' => 'required|string|max:255',
        'status' => 'required|in:0,1',
    ]);

    $term = MasterPaymentTerms::findOrFail($id); 
   $result= $term->update([
        'payment_term' => $request->payment_term,
        'payment_term_day' => $request->payment_term_day,
        'status' => $request->status,
    ]);

    if($result)
    {
    return redirect()->back()->with('success', 'Updated successfully!');
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong');
     } 
}



//Employee Type
public function employeestype()
{
  $employeetype = MasterEmployeeType::where('del_status', 0)->get();
 return view('masteremployeetype', compact('employeetype'));
}

//Store EmployeeType
public function storeemployeetype(Request $request)
{
    $request->validate([
        'role' => 'required|string|max:255',
       
    ]);

$result= MasterEmployeeType::create([
        'role' => $request->role,
        'created_by'        => Auth::user()->name ?? 'Null',
    ]);
    if($result)
    {

    return redirect()->back()->with('success', 'Employee type added!');
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong');
     } 
}

//Update EmployeeType
public function updateemployeetype(Request $request, $id)
{
    $request->validate([
        'role' => 'required|string|max:255',
        'status' => 'required|in:0,1'
    ]);

    $type = MasterEmployeeType::findOrFail($id);
   $result= $type->update([
        'role' => $request->role,
        'status' => $request->status
    ]);

    if($result)
    {
    return redirect()->back()->with('success', 'Updated successfully!');
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong');
     } 
}

//Destroy EmployeeType
public function destroyemployeetype($id)
{
    $result=MasterEmployeeType::where('id', $id)->update(['del_status' => 1]);

    if($result)
    {
     return redirect()->back()->with('success', 'deleted successfully!');
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong');
     } 

}

//TAXES
public function taxes()
{
    $taxes = MasterTaxModel::where('del_status', 0)->get(); 
    return view('master_taxes', compact('taxes')); 
}

// Store Taxes
public function taxesstore(Request $request)

{

    $request->validate([

        'tax_name' => 'required|string|max:255',

        'tax_rate' => 'required|numeric|min:0',
       

    ]);
 
    $result = MasterTaxModel::create([

    'name'        => $request->tax_name,

    'rate'        => $request->tax_rate,
    'created_by' => Auth::user()->name ?? 'SYSTEM',

]);

 if($result){

    return redirect()->back()->with('success', 'Tax added successfully.');

 }else{

     return redirect()->back()->with('error', 'Something went wrong');

 }
 

}
 
//Destroy Tax
public function destroytax($id)
{
    $tax = MasterTaxModel::findOrFail($id);
   $result= $tax->update(['del_status' => 1]); 

   if($result)
   {
    return redirect()->route('taxes')->with('success', 'Tax deleted successfully.');
   }
   else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}

//Update Tax
public function updatetax(Request $request, $id)
{
    $request->validate([
        'tax_name' => 'required|string|max:255',
        'tax_rate' => 'required|numeric',
        'status' => 'required|in:0,1',
    ]);

    $tax = MasterTaxModel::findOrFail($id);
    $result=$tax->update([
        'name' => $request->tax_name,
        'rate' => $request->tax_rate,
        'status' => $request->status,
    ]);

    if($result)
    {
    return redirect()->route('taxes')->with('success', 'Tax updated successfully.');
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong');
     } 
}



//Additional Charges
public function additionalcharges(Request $request)
{
    $tax = MasterTaxModel::where('del_status', 0)->get();
    $groups = MasterAccountGroup::where('del_status', 0)->get();
    $charges = MasterAdditionalCharges::where('del_status', 0)->get();

    $editCharge = null;
    if ($request->has('edit_id')) {
        $editCharge = MasterAdditionalCharges::find($request->edit_id);
    }

    return view('master_additional_charges', compact('tax', 'groups', 'charges', 'editCharge'));
}

//Store AdditionalCharges
public function storeadditionalcharges(Request $request)
    {
        $request->validate([
            'charge_name' => 'required|string|max:255',
            'default_value' => 'required|numeric|min:0',
            'tax_id' => 'required|exists:master_taxes,id',
            'group_id' => 'required|exists:master_account_group,id',
            'hsn_sac' => 'nullable|string|max:20',
        ]);

        $result=MasterAdditionalCharges::create([
            'uid' => $this->generateUid(),
            'charge_name' => $request->charge_name,
            'default_value' => $request->default_value,
            'tax_id' => $request->tax_id,
            'group_id' => $request->group_id,
            'hsn_sac' => $request->hsn_sac,
            'created_by'=> Auth::user()->name ?? 'Null',
        ]);
 
        if($result)
        {
        return redirect()->back()->with('success', 'Additional charge created successfully!');
        }
        else{
            return redirect()->back()->with('error', 'Something went wrong');
         } 
    }


//Update AdditionalCharge
    public function updateadditionalcharges(Request $request, $id)
{
    $charge = MasterAdditionalCharges::findOrFail($id);
   $result= $charge->update($request->all());

 if($result)
 {
    return redirect()->route('additionalcharges')->with('success', 'Charge updated');
 }
 else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}

//Delete AdditionalCharge
public function destroyadditionalcharges($id)
{
 // Soft delete by marking as deleted
    $result=MasterAdditionalCharges::where('id', $id)->update([
        'del_status' => 1,
    ]);

    if($result)
    {
    return redirect()->route('additionalcharges')->with('success', 'Charge deleted');
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong');
     } 
}


 }