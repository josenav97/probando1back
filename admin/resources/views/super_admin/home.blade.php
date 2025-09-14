@extends('admin.layouts.master')
@section('main-content')
    <div class="container">
        <div class="row pt-2">
            <div class="col-3">
                <div class="card bg-danger">
                    <div class="card-body">
                      <h5 class="card-title">Total Users</h5>
                      <p class="card-text">{{\App\Models\User::count()}}</p>
                      <a href="{{ route('super.admin.users.index') }}" class="text-dark">Click here</a>
                    </div>
                  </div>
            </div>
            <div class="col-3">
                <div class="card bg-success">
                    <div class="card-body">
                      <h5 class="card-title">Total Events</h5>
                      <p class="card-text">{{\App\Models\Event::count()}}</p>
                      <a href="{{ route('super.admin.events.index') }}" class="text-dark">Click here</a>
                    </div>
                  </div>
            </div>
            <div class="col-3">
                <div class="card bg-warning">
                    <div class="card-body">
                      <h5 class="card-title">Total Likes</h5>
                      <p class="card-text">{{\App\Models\Action::where('is_like',1)->count()}}</p>
                      <a href="{{ route('super.admin.events.index') }}" class="text-dark">Click here</a>
                    </div>
                  </div>
            </div>
            <div class="col-3">
                <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">Total Transactions</h5>
                      <p class="card-text">{{\App\Models\Transaction::count()}}</p>
                      <a href="{{ route('super.admin.transaction.list')}}">Click here</a>
                    </div>
                  </div>
            </div>
        </div>
        
    </div>
@endsection