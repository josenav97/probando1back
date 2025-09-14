@extends('admin.layouts.master')
@section('main-content')
@php
    $super = auth('super_admin')->check() ? 'super.' : '';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ $title }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route($super.'admin.projects.create') }}" class="btn btn-success">Create</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <style>
        svg{
            height: 25px;
        }
    </style>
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
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 1%">
                                #
                            </th>
                            <th style="width: 25%">
                                Project Name
                                /Creator Name
                            </th>
                            <th>
                                Assigned User Name
                            </th>
                            <th>
                                Price
                            </th>
                            <th style="width: 22%">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($allprojects as $key => $project)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    <a>
                                        {{ $project->project_name }}
                                    </a>
                                    <br />
                                    <small>
                                        <a>{{ $project->seller ? $project->seller->name : '' }}</a>
                                    </small>
                                </td>
                                <td>{{ $project->buyer ? $project->buyer->name : '' }}</td>
                                <td>{{ $project->project_price }}</td>
                                <td>
                                    <a class="btn btn-secondary btn-sm" href="{{route($super.'admin.projects.payments',$project->id)}}">
                                        <i class="fas fa-eye">
                                        </i>
                                    </a>
                                    <a class="btn btn-info btn-sm" href="{{route($super.'admin.projects.edit',$project->id)}}">
                                        <i class="fas fa-pencil-alt">
                                        </i>
                                        Edit
                                    </a>
                                    <form action="{{ route($super.'admin.projects.destroy',$project->id)}}" method="post"  class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-{{ ($project->is_delete == 1)?'success':'danger' }} btn-sm" onclick="return confirm('Are you sure you want to {{ ($project->is_delete == 1)?'Active':'Inactive' }}?')">
                                            <i class='fas fa-{{ ($project->is_delete == 1)?'check-circle':'times-circle' }}'></i>
                                            {{ ($project->is_delete)?'Active':'Inactive' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    {{ $allprojects->links() }}
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </section>
@endsection
