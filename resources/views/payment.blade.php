@extends('layouts.app')
@section('content')
@php
$users = App\Models\User::all();
@endphp
<style>
    .status-online{
        color:green;
    }
    .status-offline{
        color:red;
    }
</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <form action="{{ route('payment') }}" method="POST">
                        @csrf
                        <select name="plan_id" id="" class="form-control">
                            @foreach (\App\Models\SubscriptionPlan::all() as $plan)
                                <option value="{{$plan->id}}">{{$plan->title}}</option>
                            @endforeach
                        </select>
                        <button type="submit">Pay</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
