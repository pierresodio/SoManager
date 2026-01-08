<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Owner;

class PropertyController extends Controller
{
    public function formProperty()
    {
        // On récupère tous les propriétaires pour le <select>
        $owners = Owner::all(); 
        // On passe la variable $owners à la vue
        return view('properties/form_property', compact('owners'));

        return view('properties/form_property');
        
    }

    public function read()
    {
        
        $properties = Property::all();
        return view('properties/read_property', compact('properties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_owner'        => 'required|exists:Owners,id_owner',
            'titl_property'   => 'required|max:200',
            'type_property'   => 'required|max:50',
            'surface'         => 'nullable|numeric',
            'number_rooms'    => 'nullable|integer',
            'price_demande'   => 'required|numeric',
            'city'            => 'nullable|max:100',
            'adresse'         => 'nullable',
            'available'       => 'boolean'
        ]);

        // On ajoute automatiquement la date du jour si non fournie
        $validated['addind_date'] = now()->format('Y-m-d');
        
        // Pour le BIT SQL Server, on s'assure d'envoyer 1 ou 0
        $validated['available'] = $request->has('available') ? 1 : 0;

        Property::create($validated);

        //return back()->with('success', 'Propriété ajoutée avec succès !');
        return redirect()->route('read_property')->with('success', 'Propriété ajoutée avec succès !');
    }

}
