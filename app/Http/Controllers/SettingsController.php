<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterTaxModel;
use App\Models\POSSettingModel;
use App\Models\MasterPaymentTerms;
use App\Models\MasterAdditionalCharges;
use App\Models\MasterAccountGroup;

class SettingsController extends Controller
{

public function general(Request $request)
{
    // $tax = MasterTaxModel::where('del_status', 0)->get();
    $taxes = MasterTaxModel::where('del_status', 0)->get(); 
    $paymentterms = MasterPaymentTerms::where('del_status', 0)->get();
    $charges = MasterAdditionalCharges::where('del_status', 0)->get();
    $groups = MasterAccountGroup::where('del_status', 0)->get();

    $editCharge = null;
    if ($request->has('edit_id')) {
        $editCharge = MasterAdditionalCharges::find($request->edit_id);
    }

    return view('General_settings', compact(
        'taxes',
        'paymentterms',
        'charges',
        'groups',
        'editCharge'
    ));
}




    public function inventory()
    {
        return view();
    }
    public function posSettings()
    {
        $settings = POSSettingModel::pluck('value', 'key')->toArray(); // assuming key-value settings
        return view('pos_settings', compact('settings'));
    }
    public function updatePosSettings(Request $request)
{
    foreach ($request->except('_token') as $key => $value) {
        POSSettingModel::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    return redirect()->back()->with('success', 'Settings updated successfully!');
}

    public function Notification()
    {
        return view();
    }
    public function Purchase()
    {
        return view();
    }
    public function Sales()
    {
        return view();
    }
    public function Integration()
    {
        return view();
    }
}
