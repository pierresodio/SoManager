<?php

namespace App\Http\Controllers;
use App\Models\Sale;      // <-- Manquant
use App\Models\Rent;      // <-- Manquant
use App\Models\Property;  // <-- Manquant
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistiques des Ventes
        $totalSales = Sale::sum('final_price');
        $totalCommissions = Sale::sum('commission');
        $salesCount = Sale::count();

        // 2. Statistiques des Locations
        $activeRentsCount = Rent::where('statut_bail', 'Actif')->count();
        $monthlyRevenue = Rent::where('statut_bail', 'Actif')->sum('rent_amount');

        // 3. État du Parc Immobilier
        $availableProperties = Property::where('available', 1)->count();

        return view('dashboard', compact(
            'totalSales', 
            'totalCommissions', 
            'salesCount', 
            'activeRentsCount', 
            'monthlyRevenue', 
            'availableProperties'
        ));
    }

}
