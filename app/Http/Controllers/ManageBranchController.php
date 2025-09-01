<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BranchModel;

class ManageBranchController extends Controller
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

//View Branch Page
    public function index()
    {
        $branches = BranchModel::where('del_status', 0)->get();
        return view('branches', compact('branches'));
    }

    //Create Branch 
    public function create()
    {
        return view('branches_create');
    }


    //Store Branch
    public function store(Request $request)
    {
        $validated = $request->validate([
            'outlet_type'     => 'nullable|string|max:100',
            'name'            => 'required|string|max:150',
            'display_name'    => 'nullable|string|max:150',
            'contact_name'    => 'nullable|string|max:150',
            'mobile_no'       => 'required|string|max:20',
            'telephone'       => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:150',
            'username'        => 'nullable|string|max:100',
            'password'        => 'nullable|string|max:255',
            'year_interval'   => 'required|string|max:20',
            'gst_type'        => 'nullable|string|max:20',
            'gstin'           => 'nullable|string|max:25',
            'pan_no'          => 'nullable|string|max:20',
            'tan_no'          => 'nullable|string|max:20',
            'website'         => 'nullable|string|max:150',
            'has_fssai'       => 'nullable|boolean',
            'fssai_no'        => 'nullable|string|max:50',
            'address'         => 'required|string',
            'country'         => 'nullable|string|max:100',
            'state'           => 'required|string|max:100',
            'city'            => 'required|string|max:100',
            'postal_code'     => 'nullable|string|max:20',
            'latitude'        => 'nullable|numeric',
            'longitude'       => 'nullable|numeric',
            'opening_time'    => 'nullable',
            'closing_time'    => 'nullable',
            'ifsc'            => 'nullable|string|max:20',
            'bank_name'       => 'nullable|string|max:100',
            'branch_name'     => 'nullable|string|max:100',
            'account_no'      => 'nullable|string|max:50',
            'account_holder'  => 'nullable|string|max:100',
            'swift_code'      => 'nullable|string|max:20',
            'outlet_size'     => 'nullable|string|max:20',
        ]);

        $validated['uid'] = auth()->id();
        $validated['admin_id'] = auth()->user()->admin_id ?? null;
        $validated['has_fssai'] = $request->has('has_fssai') ? 1 : 0;
        $validated['status'] = 1;
        $validated['del_status'] = 0;

        $result=BranchModel::create($validated);

        if($result)
        {
        return redirect()->route('branches')->with('success', 'Branch created successfully!');
        }
        else{
            return redirect()->back()->with('error', 'Something went wrong');
         } 
    }

    //View Branch
    public function show($id)
    {
        $branch = BranchModel::findOrFail($id);
        return view('branchesview', compact('branch'));
    }


    //Edit Branch
    public function edit($id)
    {
        $branch = BranchModel::findOrFail($id);
        return view('branchesedit', compact('branch'));
    }


    //Update Branch
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'outlet_type'     => 'nullable|string|max:100',
            'name'            => 'required|string|max:150',
            'display_name'    => 'nullable|string|max:150',
            'contact_name'    => 'nullable|string|max:150',
            'mobile_no'       => 'required|string|max:20',
            'telephone'       => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:150',
            'username'        => 'nullable|string|max:100',
            'password'        => 'nullable|string|max:255',
            'year_interval'   => 'required|string|max:20',
            'gst_type'        => 'nullable|string|max:20',
            'gstin'           => 'nullable|string|max:25',
            'pan_no'          => 'nullable|string|max:20',
            'tan_no'          => 'nullable|string|max:20',
            'website'         => 'nullable|string|max:150',
            'has_fssai'       => 'nullable|boolean',
            'fssai_no'        => 'nullable|string|max:50',
            'address'         => 'required|string',
            'country'         => 'nullable|string|max:100',
            'state'           => 'required|string|max:100',
            'city'            => 'required|string|max:100',
            'postal_code'     => 'nullable|string|max:20',
            'latitude'        => 'nullable|numeric',
            'longitude'       => 'nullable|numeric',
            'opening_time'    => 'nullable',
            'closing_time'    => 'nullable',
            'ifsc'            => 'nullable|string|max:20',
            'bank_name'       => 'nullable|string|max:100',
            'branch_name'     => 'nullable|string|max:100',
            'account_no'      => 'nullable|string|max:50',
            'account_holder'  => 'nullable|string|max:100',
            'swift_code'      => 'nullable|string|max:20',
            'outlet_size'     => 'nullable|string|max:20',
        ]);

        $validated['has_fssai'] = $request->has('has_fssai') ? 1 : 0;

        $branch = BranchModel::findOrFail($id);
        $result=$branch->update($validated);

        if($result)
        {
        return redirect()->route('branches')->with('success', 'Branch updated successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Something went wrong');
         } 
    }


    //Destroy Branch
    public function destroy($id)
    {
        $result=BranchModel::where('id', $id)->update([
            'del_status' => 1,
        ]);
    
        if($result)
        {
        return redirect()->route('branches')->with('success', 'Branch deleted successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Something went wrong');
         } 
    }
    
}
