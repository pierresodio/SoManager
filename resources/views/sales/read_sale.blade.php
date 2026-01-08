@extends('layouts.app')

@section('title')
    <h4>List of sales</h4>
@endsection

@section('subtitle')
    <p><p>
@endsection

@section('content')
    <!--**********************************
            Content body start
        ***********************************-->
    <div class="card-header">
        <h4 class="card-title">Table sales</h4>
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
                        <th>Price</th>
                        <th>Commission name</th>
                        <th>Sale date</th>
                        <th>Notary fees</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <th></th>
                        <td>{{$sale->id_sale}}</td>
                        <td>{{$sale->property->desc_property}}</td>
                        <td>{{$sale->client->full_name}}</td>
                        <td>{{$sale->employee->full_name}}</td>
                        <td>{{$sale->final_price}}</td>
                        <td>{{$sale->commission}}</td>
                        <td>{{$sale->sale_date->format('d-m-Y')}}</td>
                        <td>{{$sale->notary_fees}}</td>

                        <!--
id_sale INT IDENTITY(1,1) PRIMARY KEY,
    id_property INT,
    id_client INT,
    id_employee INT,
    final_price DECIMAL(12, 2) NOT NULL,
    commission DECIMAL(10, 2),
    sale_date DATE DEFAULT (CURRENT_DATE),
    notary_fees DECIMAL(10, 2), -- нотариальные сборы
-->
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