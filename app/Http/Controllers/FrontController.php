<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        return view('index');
    }

    

    public function formProperty()
    {
        return view('form_property');
    }

    

    public function formEmployee()
    {
        return view('form_employee');
    }

    public function formSale()
    {
        return view('form_sale');
    }

    public function formRent()
    {
        return view('form_rent');
    }

    public function formUser()
    {
        return view('form_user');
    }
}
