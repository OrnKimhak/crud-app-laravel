<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    //index page
    public function index(){
        $employees = Employee::all();
        return view('employees.index', ['employees' => $employees]);
    }
    //create page
    public function create(){
        return view('employees.create');
    }
    // store page
    public function store(Request $request){
        // Save data to database
        $data = $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'position' => 'required|max:10',
            'salary' => 'required|numeric'
        ]);
        Employee::create($data);
        return redirect((route('employee.index')));
    }
}
