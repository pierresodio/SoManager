@extends('layouts.app')

@section('title')
    <h4>Form Property</h4>
@endsection

@section('subtitle')
    <p>Add new property<p>
@endsection

@section('content')
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Main information</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-validation">
                                    <form class="form-valide" action="{{ route('properties.store') }}" method="post">
                                        @csrf
                                        <div class="row">
                                            
                                            <div class="col-lg-6 mb-4">
                                                <div class="form-group">
                                                    <label class="text-label" for="id_owner">Owner*</label>
                                                    <div class="col-lg-14">
                                                        <select class="form-control" id="id_owner" name="id_owner" required>
                                                            @foreach($owners as $owner)
                                                                <option value="{{ $owner->id_owner }}">{{ $owner->full_name }} </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-label">Title property</label>
                                                    <input type="text" name="titl_property" class="form-control" required>
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-label">Price</label>
                                                    <input type="number" name="price_demande" class="form-control" placeholder="RUB" required>
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-label">City</label>
                                                    <input type="text" name="city" class="form-control" placeholder="City" required>
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-label">Address</label>
                                                    <input type="text" name="adresse" class="form-control" placeholder="Address" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="date" class="form-label">Adding date</label>
                                                    <input type="text" id="date" name="adding_date" class="form-control datepicker" placeholder="Sélectionnez...">
                                                </div>

                                            </div>

                                            <div class="col-xl-6 col-xxl-12">
                                                <div class="form-group">
                                                    <label class="text-label" for="type_property">Type of property (select one)</label>
                                                    <div class="col-lg-14">
                                                        <select class="form-control" id="type_property" name="type_property">
                                                            <option value="acheteur">Maison</option>
                                                            <option value="locataire" selected>Appartement</option>
                                                            <option value="acheteur">Studio</option>
                                                            <option value="acheteur">Bureau</option>
                                                            <option value="acheteur">Loft</option>
                                                            <option value="acheteur">Terrain</option>
                                                            <option value="acheteur">Immeuble</option>
                                                            <option value="acheteur">Entrepot</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="basic-form">
                                                    
                                                    <h4 class="card-title">Details</h4>
                                                    
                                                    <form>
                                                        <div class="form-row">
                                                            <div class="col-sm-7">
                                                                <input type="number" name="surface" class="form-control" placeholder="Surface m²">
                                                            </div>
                                                            <div class="col mt-2 mt-sm-0">
                                                                <input type="number" name="number_rooms" class="form-control" placeholder="Number of room">
                                                            </div>
                                                        </div>
                                                        <div class="form-row mt-2">
                                                            <div class="col mt-2 mt-sm-0">
                                                                <input type="number" name="number_salon" class="form-control" placeholder="Number of salon">
                                                            </div>
                                                            <div class="col mt-2 mt-sm-0">
                                                                <input type="number" name="number_bathroom" class="form-control" placeholder="Number of bathroom">
                                                            </div>
                                                        </div>
                                                        <div class="form-row mt-2">
                                                            <div class="col mt-2 mt-sm-0">
                                                                <input type="number" name="number_kitchen" class="form-control" placeholder="Number of kitchen">
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                                <div class="row">
                                                    <div class="col-lg-6 mb-4">
                                                        <div class="form-group pt-4">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="available" value="1" checked>
                                                                <label class="form-check-label">
                                                                    Available
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                               
                                                    <div class="col-lg-6 mb-4 pt-4">
                                                        <div class="form-group">
                                                            
                                                            <div class="col-lg-14 ml-auto">
                                                                <button type="submit" class="btn btn-primary">Submit</button>
                                                            </div>  
                                                        </div>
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

    