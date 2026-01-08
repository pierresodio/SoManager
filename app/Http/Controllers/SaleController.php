<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Sale, Property, Client, Employee};

class SaleController extends Controller
{
    public function formSale()
    {
        //return view('sales/form_sale');
        return view('sales/form_sale', [
            // On ne prend que les propriétés disponibles
            'properties' => Property::where('available', 1)->get(),
            // FILTRE ICI : On ne prend que les locataires
            'clients'    => Client::where('type_client', 'Acheteur')->get(),
            'employees'  => Employee::all(),
        ]);
    }

    public function read()
    {
        //$sales =Sale::all();
        //return view('sales/read_sale', compact('sales'));
        return view('sales/read_sale', [
            'sales'  => Sale::all(),
            // On ne prend que les propriétés disponibles
            'properties' => Property::where('available', 1)->get(),
            // FILTRE ICI : On ne prend que les locataires
            'clients'    => Client::where('type_client', 'Acheteur')->get(),
            'employees'  => Employee::all(),
        ]);
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'id_property' => 'required|exists:Properties,id_property',
        'id_client'   => 'required|exists:Clients,id_client',
        'id_employee' => 'required|exists:Employees,id_employee',
        'final_price' => 'required|numeric|min:0',
        'commission'  => 'nullable|numeric|min:0',
        'notary_fees' => 'nullable|numeric|min:0',
        'sale_date'   => 'required|date',
    ]);

    // 1. Enregistrement de la vente
    Sale::create($validated);

    // 2. Désactivation de la propriété (Elle est vendue !)
    Property::where('id_property', $request->id_property)->update(['available' => 0]);

    return redirect()->route('read_sale')->with('success', 'Vente conclue !');
}

}
