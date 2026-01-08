@extends('layouts.app')

@section('title')
    <h4>List clients</h4>
@endsection

@section('subtitle')
    <p><p>
@endsection

@section('content')
    <!--**********************************
            Content body start
        ***********************************-->
    <div class="card-header">
        <h4 class="card-title">Table clients</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-responsive-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Id</th>
                        <th>Family name</th>
                        <th>First name</th>
                        <th>Middle name</th>
                        <th>Email</th>
                        <th>Telephone number</th>
                        <th>Type of client</th>
                        <th>Budget</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr>
                        <th></th>
                        <td>{{$client->id_client}}</td>
                        <td>{{$client->family_name}}</td>
                        <td>{{$client->first_name}}</td>
                        <td>{{$client->middle_name}}</td>
                        <td>{{$client->email}}</td>
                        <td>{{$client->telephone}}</td>
                        <td>{{$client->type_client}}</td>
                        <td>{{$client->budget_max}}</td>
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