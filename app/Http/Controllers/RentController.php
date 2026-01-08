<?php

namespace App\Http\Controllers;

use App\Models\{Rent, Property, Client, Employee};
use Illuminate\Http\Request;


class RentController extends Controller
{
    public function formRent()
    {
        
        return view('rents/form_rent', [
            // On ne prend que les propriétés disponibles
            'properties' => Property::where('available', 1)->get(),
            // FILTRE ICI : On ne prend que les locataires
            'clients'    => Client::where('type_client', 'Locataire')->get(),
            'employees'  => Employee::all(),
        ]);
    }

    public function read()
    {
        //$rents =Rent::all();
        //return view('rents/read_rent', compact('rents'));
        return view('rents/read_rent', [
            'rents'  => Rent::all(),
            // On ne prend que les propriétés disponibles
            'properties' => Property::where('available', 1)->get(),
            // FILTRE ICI : On ne prend que les locataires
            'clients'    => Client::where('type_client', 'Locataire')->get(),
            'employees'  => Employee::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_property' => 'required|exists:Properties,id_property',
            'id_client'   => 'required|exists:Clients,id_client',
            'id_employee' => 'required|exists:Employees,id_employee',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after:start_date',
            'rent_amount' => 'required|numeric|min:0',
            'caution'     => 'nullable|numeric|min:0',
            'statut_bail' => 'required|string',
        ]);

        Rent::create($validated);

        // Optionnel : Marquer la propriété comme non disponible
        Property::where('id_property', $request->id_property)->update(['available' => 0]);

        return redirect()->route('read_rent')->with('success', 'Bail enregistré !');
    }
}




