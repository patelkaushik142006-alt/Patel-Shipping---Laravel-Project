<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    // Add Employee Page

    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $branches = DB::table('branches')
            ->orderBy('branch_name')
            ->get();

        return view('employees.create', compact('branches'));
    }


    // Save Employee

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $request->validate([
            'name' => 'required|string|max:255',
            
            'email' => 'required|email|unique:users,email',
            
            'mobile_no' => 'required|digits:10|unique:users,mobile_no',
            
            'branch_id' => 'required',
            
            'password' => 'required|min:8|confirmed',
            ]);
            
            // dd(auth()->user()->company_name);
        User::create([

            'name' => $request->name,

            'email' => $request->email,

            'mobile_no' => $request->mobile_no,

            'branch_id' => $request->branch_id,

            'company_name' => auth()->user()->company_name,

            'password' => Hash::make($request->password),

            'role' => 'employee',

        ]);

        return redirect()->route('employees.create')
            ->with('success', 'Employee Created Successfully!');
    }
}