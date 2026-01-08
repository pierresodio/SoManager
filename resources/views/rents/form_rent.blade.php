@extends('layouts.app')

@section('title')
    <h4>Form rent</h4>
@endsection

@section('subtitle')
    <p>Add new rent<p>
@endsection

@section('content')
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Main information</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-validation">
                                    <form class="form-valide" action="{{ route('rents.store') }}" method="post">
                                        @csrf
                                        <div class="row">
                                            
                                            <div class="col-lg-6 mb-4">
                                                <div class="form-group">
                                                    <label class="text-label">Property</label>
                                                    <select class="form-control" id="id_property" name="id_property">
                                                        @foreach($properties as $prop)
                                                            <option value="{{ $prop->id_property }}">{{ $prop->desc_property }}</option>
                                                        @endforeach
                                                    </select>                                                
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-label">Client</label>
                                                    <select class="form-control" name="id_client">
                                                        @foreach($clients as $client)
                                                            <option value="{{ $client->id_client }}">{{ $client->full_name }} </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-label">Employee</label>
                                                    <select class="form-control" name="id_employee">
                                                        @foreach($employees as $emp)
                                                            <option value="{{ $emp->id_employee }}">{{ $emp->full_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="date" class="form-label">Starting date*</label>
                                                        <input type="text" id="start_date" name="start_date" class="form-control datepicker" placeholder="Select..." required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="date" class="form-label">Ending date*</label>
                                                        <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="Select..." required>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="col-xl-6 col-xxl-12">
                                                <div class="form-group">
                                                    <label class="text-label">Rent amount*</label>
                                                    <input type="number" name="rent_amount" step="0.01" class="form-control" placeholder="RUB" required>
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-label">Caution</label>
                                                    <input type="number" name="caution" step="0.01" class="form-control" placeholder="RUB">
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-label" for="type_client">Status bail</label>
                                                    <div class="col-lg-14">
                                                        <select class="form-control" id="sel1" name="statut_bail">
                                                            <option value="acheteur" selected>Actif</option>
                                                            <option value="locataire" >Terminé</option>
                                                            <option value="acheteur">Résilié</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-white">-</label>
                                                    <div class="col-lg-14 ml-auto">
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

    