@extends('layouts.app')

@section('title')
    <h4>List owners</h4>
@endsection

@section('subtitle')
    <p><p>
@endsection

@section('content')
    <!--**********************************
            Content body start
        ***********************************-->
    <div class="card-header">
        <h4 class="card-title">Table owners</h4>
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
                        <th>Telephone name</th>
                        <th>Adress</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($owners as $owner)
                    <tr>
                        <th>1</th>
                        <td>{{$owner->id_owner}}</td>
                        <td>{{$owner->family_name}}</td>
                        <td>{{$owner->first_name}}</td>
                        <td>{{$owner->middle_name}}</td>
                        <td>{{$owner->email}}</td>
                        <td>{{$owner->telephone}}</td>
                        <td>{{$owner->adresse}}</td>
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