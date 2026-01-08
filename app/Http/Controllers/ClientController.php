<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    public function formClient()
    {
        return view('clients/form_client');
    }

    public function read()
    {
        $clients = Client::all();
        return view('clients/read_client', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'family_name' => 'required|max:50',
            'first_name'  => 'required|max:50',
            'middle_name' => 'required|max:50',
            'telephone'   => 'nullable|max:20',
            'email'       => 'nullable|email|unique:Clients,email',
            'type_client' => 'nullable|max:50',
            'budget_max'  => 'nullable|numeric|min:0|max:9999999999.99',
        ]);

        Client::create($validated);

        return back()->with('success', 'Client enregistré avec succès !');
    }
}
