@extends('layouts.app')

@section('title')
    <h4>List employees</h4>
@endsection

@section('subtitle')
    <p><p>
@endsection

@section('content')
    <!--**********************************
            Content body start
        ***********************************-->
    <div class="card-header">
        <h4 class="card-title">Table employees</h4>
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
                        <th>Poste</th>
                        <th>Email</th>
                        <th>Telephone number</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $employee)
                    <tr>
                        <th></th>
                        <td>{{$employee->id_employee}}</td>
                        <td>{{$employee->family_name}}</td>
                        <td>{{$employee->first_name}}</td>
                        <td>{{$employee->middle_name}}</td>
                        <td>{{$employee->poste}}</td>
                        <td>{{$employee->email}}</td>
                        <td>{{$employee->telephone}}</td>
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