@extends('layouts.app')

@section('title')
    <h4>Form Property</h4>
@endsection

@section('subtitle')
    <p>Add new property<p>
@endsection

@section('content')


    <form action="{{ route('properties.store') }}" method="POST">
        @csrf
        
        <!-- Choix du propriétaire -->
        <select name="id_owner" required>
            @foreach($owners as $owner)
                <option value="{{ $owner->id_owner }}">{{ $owner->full_name }}</option>
            @endforeach
        </select>

        <input type="text" name="titl_property" placeholder="Titre de l'annonce" required>
        
        <div style="display: flex; gap: 10px;">
            <input type="number" name="surface" placeholder="Surface (m²)">
            <input type="number" name="price_demande" placeholder="Prix demandé" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <input type="number" name="number_rooms" placeholder="Chambres">
            <input type="number" name="number_salon" placeholder="Salons">
            <input type="number" name="number_bathroom" placeholder="SDB">
            <input type="number" name="number_kitchen" placeholder="Cuisine">
        </div>

        <input type="text" name="city" placeholder="Ville">
        <textarea name="adresse" placeholder="Adresse complète"></textarea>

        <label>
            <input type="checkbox" name="available" value="1" checked> Disponible immédiatement
        </label>

        <button type="submit">Publier la propriété</button>
    </form>
@endsection