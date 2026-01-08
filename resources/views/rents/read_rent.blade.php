@extends('layouts.app')

@section('title')
    <h4>List rents</h4>
@endsection

@section('subtitle')
    <p><p>
@endsection

@section('content')
    <!--**********************************
            Content body start
        ***********************************-->
    <div class="card-header">
        <h4 class="card-title">Table rents</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-responsive-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Id</th>
                        <th>Property</th>
                        <th>Client</th>
                        <th>Employee</th>
                        <th>Start date</th>
                        <th>End date</th>
                        <th>Rent amount</th>
                        <th>Caution</th>
                         <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rents as $rent)
                    <tr>
                        <th></th>
                        <td>{{$rent->id_rent}}</td>
                        <td>{{$rent->property->desc_property}} </td>
                        <td>{{$rent->client->full_name}}</td>
                        <td>{{$rent->employee->full_name}}</td>
                        <td>{{$rent->start_date->format('d-m-Y')}}</td>
                        <td>{{$rent->end_date}}</td>
                        <td>{{$rent->rent_amount}}</td>
                        <td>{{$rent->caution}}</td>
                        <td>{{$rent->statut_bail}}</td>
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