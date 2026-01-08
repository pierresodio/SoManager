<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
     public function formEmployee()
    {
        return view('employees/form_employee');
    }

    public function read()
    {
        $employees = Employee::all();
        return view('employees/read_employee', compact('employees'));
    }

    public function store(Request $request)
    {
        // 1. Validation (obligatoire pour la sécurité !)
        $validated = $request->validate([
            'family_name' => 'required|max:50',
            'first_name'  => 'required|max:50',
            'middle_name' => 'required|max:50',
            'email'       => 'required|email|unique:Employees,email',
            'poste'       => 'nullable|max:50',
            'telephone'   => 'nullable|max:20',
        ]);

        // 2. Insertion
        Employee::create($validated);

        return view('read-employee')->with('success', 'Employé ajouté avec succès !');
    }
}
