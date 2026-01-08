@extends('layouts.app')

@section('title')
    <h1>Dashboard SoManager - 2026</h1>
@endsection


@section('content')

    <div style="font-family: sans-serif; padding: 20px; background: #f4f7f6;">

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
            
            <!-- Carte Ventes -->
            <div style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid #2563eb;">
                <small style="color: #666;">Sales Revenue</small>
                <h2 style="margin: 10px 0;">{{ number_format($totalSales, 2, ',', ' ') }} RUB</h2>
                <p style="font-size: 0.9em;">{{ $salesCount }} transactions concluded</p>
            </div>

            <!-- Carte Commissions -->
            <div style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid #059669;">
                <small style="color: #666;">Total Commissions</small>
                <h2 style="margin: 10px 0;">{{ number_format($totalCommissions, 2, ',', ' ') }} RUB</h2>
                <p style="font-size: 0.9em; color: #059669;">Net agency income</p>
            </div>

            <!-- Carte Locations -->
            <div style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid #d97706;">
                <small style="color: #666;">Monthly Rental Income</small>
                <h2 style="margin: 10px 0;">{{ number_format($monthlyRevenue, 2, ',', ' ') }} RUB</h2>
                <p style="font-size: 0.9em;">{{ $activeRentsCount }} active leases</p>
            </div>

            <!-- Carte Disponibilité -->
            <div style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid #7c3aed;">
                <small style="color: #666;">Available Properties</small>
                <h2 style="margin: 10px 0;">{{ $availableProperties }}</h2>
                <p style="font-size: 0.9em;"><a href="{{ route('form_property') }}">Add a property</a></p>
            </div>

        </div>
    </div>

@endsection
