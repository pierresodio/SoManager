@extends('layouts.app')

@section('title')
    <h4>Form sale</h4>
@endsection

@section('subtitle')
    <p>Add new sale<p>
@endsection

@section('content')
<!-- resources/views/users/create.blade.php -->

    <div style="max-width: 400px; margin: 20px auto; font-family: sans-serif;">
        <h3>Créer un compte utilisateur</h3>

        @if(session('success'))
            <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
        @endif

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <!-- Sélection de l'employé -->
            <div style="margin-bottom: 10px;">
                <label>Employé :</label><br>
                <select name="id_employee" required style="width: 100%; padding: 8px;">
                    <option value="">-- Choisir un employé --</option>
                    @foreach($employeesWithoutAccount as $emp)
                        <option value="{{ $emp->id_employee }}">
                            {{ strtoupper($emp->family_name) }} {{ $emp->first_name }}
                        </option>
                    @endforeach
                </select>
                @error('id_employee') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <!-- Identifiant -->
            <div style="margin-bottom: 10px;">
                <label>Login :</label><br>
                <input type="text" name="login" value="{{ old('login') }}" required style="width: 100%; padding: 8px;">
                @error('login') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <!-- Mot de passe -->
            <div style="margin-bottom: 10px;">
                <label>Mot de passe :</label><br>
                <input type="password" name="psw" required style="width: 100%; padding: 8px;">
                @error('psw') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <!-- Rôle -->
            <div style="margin-bottom: 15px;">
                <label>Rôle :</label><br>
                <select name="role" style="width: 100%; padding: 8px;">
                    <option value="Utilisateur">Utilisateur</option>
                    <option value="Administrateur">Administrateur</option>
                    <option value="Manager">Manager</option>
                </select>
            </div>

            <button type="submit" style="background: #2563eb; color: white; border: none; padding: 10px 20px; cursor: pointer; width: 100%;">
                Créer l'utilisateur
            </button>
        </form>
    </div>
@endsection
