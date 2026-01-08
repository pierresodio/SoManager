@extends('layouts.app')

@section('title')
    <h4>Form Client</h4>
@endsection

@section('subtitle')
    <p>Add new client<p>
@endsection

@section('content')
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Form Validation</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-validation">
                                    <form class="form-valide" action="{{ route('clients.store') }}" method="post">
                                        @csrf
                                        <div class="row">
                                            <div class="col-xl-6">
                                                <div class="form-group row">
                                                    <label class="col-lg-4 col-form-label" for="family_name">Family name
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="family_name" name="family_name" placeholder="Enter family name">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-lg-4 col-form-label" for="first_name">First nane <span
                                                            class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Enter first name">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-lg-4 col-form-label" for="middle_name">Middle name</label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Enter middle name">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-lg-4 col-form-label" for="email">E-mail</label>
                                                    <div class="col-lg-6">
                                                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter e-mail">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-6">
                                                <div class="form-group row">
                                                    <label class="col-lg-4 col-form-label" for="telephone">Telephone
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Enter phone number">
                                                    </div>
                                                </div>
                                            
                                                <div class="form-group row">
                                                    <label class="col-lg-4 col-form-label" for="type_client">Type of client (select one):</label>
                                                    <div class="col-lg-6">
                                                        <select class="form-control" id="sel1" name="type_client">
                                                            <option value="Acheteur">Acheteur</option>
                                                            <option value="Locataire" selected>Locataire</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-lg-4 col-form-label" for="budget_max">Budget (RUB) : 1500.50</label>
                                                    <div class="col-lg-6">
                                                        <input type="number" step="0.01" class="form-control" id="budget_max" name="budget_max" placeholder="Enter budget max">
                                                        <!--
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">RUB</span>
                                                        </div>
                                                        -->
                                                    </div>                                                    
                                                </div>
                                                
                                                <div class="form-group row">
                                                    <div class="col-lg-8 ml-auto">
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                </div>

                                            </div>
                                            
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->

@endsection