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
                    <h1>Subscription List</h1>
                </div>
                <div class="col-sm-6">
                    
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
                <div class="container mt-3">
                    <form action="{{ route('super.admin.subscription.search') }}" method="POST">
                        @csrf
                        <div class="form-group row">
                            <label for="user_id" class="col-sm-2 col-form-label">User:</label>
                            <div class="col-sm-10">
                                <select id="user_id" name="user_id" class="form-control">
                                    <option value="">Select User</option>
                                    @foreach(\App\Models\User::all() as $user)
                                        <option value="{{ $user->id }}" @if(isset($data['user_id']) && $data['user_id'] == $user->id) selected @endif>{{ $user->fname }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <label for="plan_id" class="col-sm-2 col-form-label">Subscription Plan:</label>
                            <div class="col-sm-10">
                                <select id="plan_id" name="plan_id" class="form-control">
                                    <option value="">Select Plan</option>
                                    @foreach(\App\Models\SubscriptionPlan::all() as $plan)
                                        <option value="{{ $plan->id }}" @if(isset($data['plan_id']) && $data['plan_id'] == $plan->id) selected @endif>{{ $plan->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
        
                        <div class="form-group row">
                            <label for="start_date" class="col-sm-2 col-form-label">Start Date:</label>
                            <div class="col-sm-10">
                                <input type="date" id="start_date" name="start_date" class="form-control" value="{{ $data['start_date'] ?? '' }}">
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <label for="end_date" class="col-sm-2 col-form-label">End Date:</label>
                            <div class="col-sm-10">
                                <input type="date" id="end_date" name="end_date" class="form-control" value="{{ $data['end_date'] ?? '' }}">
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <label for="is_lifetime" class="col-sm-2 col-form-label">Is Lifetime:</label>
                            <div class="col-sm-10">
                                @php
                                    $is_lifetime = $data['is_lifetime']??'';
                                @endphp
                                <select id="is_lifetime" name="is_lifetime" class="form-control">
                                    <option value="">Select Is Lifetime</option>
                                    <option value="1" {{ $is_lifetime == '1' ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ $is_lifetime == '0' ? 'selected' : '' }}>No</option>
                                </select>
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <label for="status" class="col-sm-2 col-form-label">Status:</label>
                            <div class="col-sm-10">
                                @php
                                    $status = $data['status'] ?? '';
                                @endphp
                                <select id="status" name="status" class="form-control">
                                    <option value="">Select Status</option>
                                    <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <div class="col-sm-10 offset-sm-2">
                                <button type="submit" class="btn btn-primary">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <tr>
                                <th>ID</th>
                                <th>User </th>
                                <th>Subscription Plan</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Is Lifetime</th>
                                <th>Status</th>
                            </tr>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subscription_list as $data)
                            <tr>
                                <td>{{ $data->id }}</td>
                                <td>{{ $data->user->fname ??'' }}</td>
                                <td>{{ $data->plan->title ?? ''  }}</td>
                                <td>{{ $data->start_date }}</td>
                                <td>{{ $data->end_date }}</td>
                                <td>{{ $data->is_lifetime ? 'Yes' : 'No' }}</td>
                                <td>{{ $data->status }}</td>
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
