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
                    <h1>Subscription Plan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            @auth('super_admin')
                                <a href="{{ route('super.admin.subscirption-plans.create') }}" class="btn btn-success">Create</a>
                            @else
                                @can('create-user')
                                    <a href="{{ route('admin.subscirption-plans.create') }}" class="btn btn-success">Create</a>
                                @endcan
                            @endauth
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <style>
        svg {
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
                            <th style="width: 1%">#</th>
                            <th style="width: 15%">Title</th>
                            <th>Description</th>
                            <th>MRP Price</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subscirption_plans as $k => $plan)
                            <tr>
                                <td>{{ $k + 1 }}</td>
                                <td>{{ $plan->title }}</td>
                                <td>{{ $plan->description }}</td>
                                <td>{{ $plan->mrp_price }}</td>
                                <td>{{ $plan->price }}</td>
                                <td>
                                    <a href="{{ route($super . 'admin.subscirption-plans.show', $plan->id) }}"
                                        class="btn btn-secondary btn-sm"> <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="{{ route($super . 'admin.subscirption-plans.edit', $plan->id) }}"
                                        class="btn btn-primary btn-sm"> <i class="fas fa-pencil-alt"></i> Edit
                                    </a>
                                    <form action="{{ route($super . 'admin.subscirption-plans.destroy', $plan->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('You sure delete this plan.')"> <i
                                                class='fas fa-trash-alt'></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- <div class="mt-2">
                {{ $events->links() }}
            </div> --}}
            </div>

            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </section>
@endsection
