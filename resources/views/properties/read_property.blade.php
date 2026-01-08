@extends('layouts.app')

@section('title')
    <h4>List of properties</h4>
@endsection

@section('subtitle')
    <p><p>
@endsection

@section('content')
    <!--**********************************
            Content body start
        ***********************************-->
    <div class="card-header">
        <h4 class="card-title">Table properties</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-responsive-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Id</th>
                        <th>Owner</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Surface</th>
                        <th>Rooms</th>
                        <th>Salon</th>
                        <th>Bathroom</th>
                        <th>Kitchen</th>
                        <th>Price</th>
                        <th>City</th>
                        <th>Adress</th>
                        <th>Available</th>
                        <th>Adding date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($properties as $property)
                    <tr>
                        <th></th>
                        <td>{{$property->id_property}}</td>
                        <td>{{$property->id_owner}}</td>
                        <td>{{$property->titl_property}}</td>
                        <td>{{$property->type_property}}</td>
                        <td>{{$property->surface}}</td>
                        <td>{{$property->number_rooms}}</td>
                        <td>{{$property->number_salon}}</td>
                        <td>{{$property->number_bathroom}}</td>
                        <td>{{$property->number_kitchen}}</td>
                        <td>{{$property->price_demande}}</td>
                        <td>{{$property->city}}</td>
                        <td>{{$property->adresse}}</td>
                        <td>{{$property->available}}</td>
                        <td>{{$property->addind_date}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
                        
        <!--**********************************
            Content body end
        ***********************************-->

        
    </div>

@endsection