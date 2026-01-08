<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Owner;

class OwnerController extends Controller
{
    public function formOwner()
    {
        return view('owners/form_owner');
    }
    
    public function read()
    {
        //$owners = \App\Models\Owner::all(); // Récupère tous les enregistrements
        $owners = Owner::all(); // Récupère tous les enregistrements
        return view('owners/read_owner', compact('owners'));
    }
}
