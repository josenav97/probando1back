@extends('admin.layouts.master')
@section('main-content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>All Payment Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="card">
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 1%">
                                #
                            </th>
                            <th style="width: 25%">
                                Project Name
                            </th>
                            <th>
                                Reference/
                                Payment Id
                            </th>
                            <th>
                                Email
                            </th>
                            <th>
                                Contact Number
                            </th>
                            <th>
                                Ammount
                            </th>
                            <th>
                                Payment Mode
                            </th>
                            <th>
                                Tax
                            </th>
                            <th>
                                Milestone Ammount
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($paymentDetail as $key => $pDetail)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    <a>
                                        {{ $pDetail->project->project_name }}
                                    </a>
                                </td>
                                <td>{{ $pDetail->reference_id }}/<br>
                                    {{ $pDetail->payment_id }}</td>
                                <td>{{ $pDetail->email }}</td>
                                <td>{{ $pDetail->phone }}</td>
                                <td>{{ $pDetail->transaction_amount }}</td>
                                <td>{{ $pDetail->payment_mode }}</td>
                                <td>{{ $pDetail->tax }}</td>
                                <td>{{ $pDetail->milestone->amount }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </section>
    <!-- Main content -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>All Milestones</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content">
        <!-- Default box -->
        <div class="card">
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 1%">
                                #
                            </th>
                            <th style="width: 25%">
                                Project Name
                            </th>
                            <th>
                                Amount
                            </th>
                            <th>
                                Stating Data
                            </th>
                            <th>
                                Endting Date
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($milestone as $key => $record)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    <a>
                                        {{ $record->project->project_name }} ( {{ $record->milestone_number }} )
                                    </a>
                                </td>
                                <td>{{ $record->amount }}</td>
                                <td>{{ $record->start_date }}</td>
                                <td>{{ $record->end_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </section>
@endsection
