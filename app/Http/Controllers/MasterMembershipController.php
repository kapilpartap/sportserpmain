<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MasterMembership;

class MasterMembershipController extends Controller
{
    //Generate Unique Id
    private function generateUid($length = 10)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $uid = '';
    for ($i = 0; $i < $length; $i++) {
        $uid .= $characters[random_int(0, strlen($characters) - 1)];
    }
    return $uid;
}

//View MasterMembership Page
    public function index()
    {
        $memberships = MasterMembership::where('del_status', 0)->get();
        return view('mastermembership', compact('memberships'));
    }

    //Store Membership
    public function store(Request $request)
    {
        $request->validate([
            'membership_name' => 'required|string|max:255',
            'membership_day' => 'required|integer',
            'membership_amount' => 'required|numeric'
        ]);

        $membership = MasterMembership::create([
            'uid' => $this->generateUid(), // Generates something like MEM-66ab3f2db0d63
            'membership_name' => $request->membership_name,
            'membership_day' => $request->membership_day,
            'membership_amount' => $request->membership_amount,
            'created_by'        => Auth::user()->name ?? 'Null',
        ]);
        if($membership)
        {
       return redirect()->back()->with('success', 'Membership added successfully!');
        }
        else{
            return redirect()->back()->with('error', 'Something went wrong');
         } 
    }

    //UpdateMembership
public function update(Request $request, $id)
{
    $request->validate([
        'membership_name' => 'required|string|max:255',
        'membership_day' => 'required|numeric',
        'membership_amount' => 'required|numeric',
        'status' => 'required|in:0,1',
    ]);

    $membership = MasterMembership::findOrFail($id);
   $result= $membership->update([
        'membership_name' => $request->membership_name,
        'membership_day' => $request->membership_day,
        'membership_amount' => $request->membership_amount,
        'status' => $request->status
    ]);
 if($result)
 {
    return redirect()->back()->with('success', 'Membership updated successfully!');
 }
 else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}

//Destroy Membership

public function destroy($id)
{
    $membership = MasterMembership::findOrFail($id);
  $result= $membership->update(['del_status' => 1]);

    if($result)
 {
    return redirect()->back()->with('success', 'Membership delted successfully!');
 }
 else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}

}

