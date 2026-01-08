<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;


use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;

class UserController extends Controller
{/*
    public function formUser()
    {
        return view('users/form_user');
    }
*/
    // C'EST ICI : La méthode pour afficher le formulaire
    public function formUser()
    {
        // On récupère uniquement les employés qui n'ont pas encore de compte utilisateur
        $employeesWithoutAccount = Employee::doesntHave('user')->get();

        // On envoie cette liste à la vue
        return view('users/form_user', compact('employeesWithoutAccount'));
    }

    // La méthode pour enregistrer les données
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_employee' => 'required|exists:Employees,id_employee|unique:Users,id_employee',
            'login'       => 'required|unique:Users,login|max:50',
            'psw'         => 'required|min:6',
            'role'        => 'nullable|max:100',
        ]);

        // On hache le mot de passe avant l'insertion !
        $validated['psw'] = Hash::make($request->psw);

        User::create($validated);

        return redirect()->route('form_user')->with('success', 'Compte créé !');
    }

    public function read()
    {
        $users =User::all();
        return view('users/read_user', compact('users'));
    }
}
