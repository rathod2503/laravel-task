<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('company')->paginate(5);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $companies = Company::all();
        return view('employees.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'company_id' => 'required|exists:companies,id',
            'email' => 'nullable|email',
            'phone_no' => 'required|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'status' => 'required|in:1,2',
        ]);

        $imagePath = null;

        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profiles', 'public');
        }

        Employee::create([
            'first_name'     => $request->first_name,
            'last_name'      => $request->last_name,
            'company_id'     => $request->company_id,
            'email'          => $request->email,
            'phone_no'       => $request->phone_no,
            'profile_image'  => $imagePath,
            'status'         => $request->status,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully!');
    }


    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $companies = Company::all();

        return view('employees.edit', compact('employee', 'companies'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name'    => 'required',
            'last_name'     => 'required',
            'company_id'    => 'required|exists:companies,id',
            'email'         => 'required|email|unique:employees,email,' . $id,
            'phone_no'      => 'required',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status'        => 'required|in:1,2',
        ]);

        $employee = Employee::findOrFail($id);
        $data = $request->except('profile_image');

        if ($request->hasFile('profile_image')) {
            if ($employee->profile_image && Storage::exists('public/' . $employee->profile_image)) {
                Storage::delete('public/' . $employee->profile_image);
            }

            $image = $request->file('profile_image');
            $resized = Image::make($image)->fit(100, 100);
            $name = time() . '.' . $image->getClientOriginalExtension();
            $path = 'profiles/' . $name;

            Storage::put('public/' . $path, (string) $resized->encode());

            $data['profile_image'] = $path;
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }


    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        if ($employee->profile_image && Storage::exists('public/' . $employee->profile_image)) {
            Storage::delete('public/' . $employee->profile_image);
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully!');
    }
}
