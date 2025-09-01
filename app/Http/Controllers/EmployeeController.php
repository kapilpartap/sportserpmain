<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\PurchaseTax;
use App\Models\MasterTaxModel;
use App\Models\BranchModel;
use App\Models\MasterEmployeeType;
use Illuminate\Validation\ValidationException;

class EmployeeController extends Controller
{
    // Show Employee Page
    public function index()
    {
        $employees = Employee::where('del_status', 0)->get(); 
        return view('employeepage', compact('employees'));
    }


    // Create Employee 
    public function create()
    {
        $employeeTypes=MasterEmployeeType::where('del_status',0)->get();
        $purchaseTaxes = MasterTaxModel::where('del_status', 0)->get();
        return view('employee_add', compact('purchaseTaxes','employeeTypes'));
        
    }


    // Store Employee Data
    public function store(Request $request)
    {
        $isAjax = $request->expectsJson();

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'mobile_no' => ['required', 'digits:10'],
                'pan_no'    => ['nullable', 'digits:12'],
                'email' => 'nullable|email|max:255',
                'group' => 'nullable|numeric',
                'is_manager' => 'nullable|numeric',
                'is_delivery_user' => 'nullable|numeric',
                'is_salary_account' => 'nullable|numeric',
                'address' => 'nullable|string|max:500',
                'country' => 'nullable|string|max:100',
                'state' => 'nullable|string|max:100',
                'city' => 'nullable|string|max:100',
                'zip_code' => 'nullable|string|max:10',
                'bank_name' => 'nullable|string|max:255',
                'branch_name' => 'nullable|string|max:255',
                'account_no' => 'nullable|string|max:30',
                'ifsc_code' => 'nullable|string|max:20',
                'account_holder_name' => 'nullable|string|max:255',
                'swift_code' => 'nullable|string|max:20',
                'wages' => 'nullable|numeric',
                'commission_percent' => 'nullable|numeric',
                'extra_wages' => 'nullable|numeric',
                'target' => 'nullable|string|max:255',
            ],
            [
                'mobile_no.digits' => 'Mobile number must be exactly 10 digits.',
                'pan_no.digits'    => 'PAN number must be exactly 12 digits.',
            ]);

            do {
                $unique_id = 'EMP' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 8));
            } while (Employee::where('unique_id', $unique_id)->exists());

            $branch = BranchModel::where('name', $request->branch_name)->first();
            $branch_id = $branch ? $branch->id : null;

            // $selectedRoleName = $request->input('user_type');
            //  $user_type_id = MasterEmployeeType::where('role', $selectedRoleName)->value('id');


            $validated['unique_id'] = $unique_id;
            $validated['branch_id'] = $branch_id;
            // $validated['user_type'] = $user_type_id; 
            $validated['status'] = 1;
            $validated['del_status'] = 0;

            Employee::create($validated);

            if ($isAjax) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Employee created successfully.',
                ]);
            }

            return redirect()->route('employee')->with('success', 'Employee created successfully.');
        } catch (ValidationException $e) {
            if ($isAjax) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        } catch (\Throwable $e) {
            if ($isAjax) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong.',
                    'error' => $e->getMessage(),
                ], 500);
            }
            throw $e;
        }
    }

    // View Employee Data
    public function show($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employee_view', compact('employee'));
    }

    //Edit Employee Data
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $purchaseTaxes = MasterTaxModel::all();
        return view('employee_edit', compact('employee','purchaseTaxes'));
    }


    //Update Employee Data
    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'mobile_no' => ['required', 'digits:10'],
        'pan_no' => ['nullable', 'digits:12'],
        'email' => 'nullable|email',
        'address' => 'nullable|string',
        'country' => 'nullable|string',
        'state' => 'nullable|string',
        'city' => 'nullable|string',
        'zip_code' => 'nullable|string|max:10',
        'is_manager' => 'nullable|numeric',
        'is_delivery_user' => 'nullable|numeric',
        'is_salary_account' => 'nullable|numeric',
        'group' => 'nullable|numeric',
        'branch_name' => 'nullable|string',
        'bank_name' => 'nullable|string',
        'account_no' => 'nullable|string|max:20',
        'ifsc_code' => 'nullable|string|max:15',
        'account_holder_name' => 'nullable|string|max:100',
        'swift_code' => 'nullable|string|max:20',
        'wages' => 'nullable|numeric',
        'extra_wages' => 'nullable|numeric',
        'commission_percent' => 'nullable|numeric',
        'target' => 'nullable|numeric',
    ]);
    // echo $request->group;

    $employee = Employee::findOrFail($id);
  $result= $employee->update($request->all());

if($result)
{
    return redirect()->route('employee', $employee->id)->with('success', 'Employee updated successfully.');
}
else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}

// Destroy Employee Data
public function destroy(Request $request)
{
    $result=  DB::table('employees')->where('id', $request->id)->update([
            'del_status' => 1,
        ]);

        if($result){
            return response()->json(['success' => true, 'mssg' => 'Employee Deleted Successfully !']);
        }else{
            return response()->json(['error' => true, 'mssg' => 'Something Went Wrong!']);
        }
    

}


// AddType For Employee Type
public function addType(Request $request)
{
    $request->validate([
        'role' => 'required|string|max:255|unique:master_employees_type,role'
    ]);

    $type = MasterEmployeeType::create([
        'role' => $request->role,
    ]);

    return response()->json([
        'success' => true,
        'role' => $type->role
    ]);
}




}
