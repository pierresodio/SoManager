@extends('layouts.app')

@section('title')
    <h4>Form sale</h4>
@endsection

@section('subtitle')
    <p>Add new sale<p>
@endsection

@section('content')
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"></h4>
                            </div>
                            <div class="card-body">
                                <div class="form-validation">
                                    <form class="form-valide" action="{{ route('sales.store') }}" method="post">
                                        @csrf
                                        <div class="row">
                                            
                                            <div class="col-lg-6 mb-4">
                                                <div class="form-group">
                                                    <label class="text-label" for="property">Property</label>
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

                                                <div class="form-group">
                                                    <label class="text-label">Price</label>
                                                    <input type="number" step="0.01" name="final_price" class="form-control" placeholder="RUB" required>
                                                </div>
                                              
                                            </div>

                                            <div class="col-xl-6 col-xxl-12">
                                                
                                                <div class="form-group">
                                                    <label class="text-label">Commission</label>
                                                    <input type="number" step="0.01" name="commission" class="form-control" placeholder="RUB">
                                                </div>

                                                <div class="form-group">
                                                    <label for="date" class="form-label">Sale date</label>
                                                    <input type="date" id="sale_date" name="sale_date" class="form-control datepicker" placeholder="Select a date...">
                                                </div>

                                                <div class="form-group">
                                                    <label class="text-label">Notary fees</label>
                                                    <input type="number" step="0.01" name="notary_fees" class="form-control" placeholder="RUB" required>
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

    