@extends('admin.layouts.master')
@section('main-content')
<style>
    body {
        background-color: #f8f9fa;
        padding-top: 40px;
    }
    .card {
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .card-header {
        border-bottom: none;
    }
    .card-header h2 {
        margin-bottom: 0;
    }

    .user-info {
        list-style: none;
        padding-left: 0;
    }
    .user-info li {
        margin-bottom: 15px;
    }
    .user-info strong {
        font-weight: bold;
        color: #007bff;
    }
    .profile-pic {
        max-width: 200px;
        border-radius: 10px;
    }
</style>
<div class="container">
    <div class="row justify-content-center mt-2">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2>Subscription Plan Details</h2>
                </div>
                <div class="card-body">
                    <ul class="user-info">
                        <li><strong>Title:</strong> {{ $subscirption_plan->title }}</li>
                        <li><strong>Description:</strong> {{ $subscirption_plan->description }}</li>
                        <li><strong>MRP Price:</strong> {{ $subscirption_plan->mrp_price }}</li>
                        <li><strong>Price:</strong> {{ $subscirption_plan->price }}</li>
                        <li><strong>Is Lifetime:</strong> {{ $subscirption_plan->is_lifetime ? 'Yes' : 'No' }}</li>
                        <li><strong>Duration:</strong> {{ $subscirption_plan->duration }} @if ($subscirption_plan->duration > 1)
                            Months
                            @else
                            Month
                        @endif</li>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
