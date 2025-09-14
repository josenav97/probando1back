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
                    <h1>Transaction List</h1>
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
                    <form action="{{ route('super.admin.transaction.search') }}" method="POST">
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
                            <label for="email" class="col-sm-2 col-form-label">Email:</label>
                            <div class="col-sm-10">
                                <input type="email" id="email" name="email" class="form-control" placeholder="Enter email" value="{{ $data['email'] ?? '' }}">
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <label for="amount" class="col-sm-2 col-form-label">Amount:</label>
                            <div class="col-sm-10">
                                <input type="text" id="amount" name="amount" class="form-control" placeholder="Enter amount" value="{{ $data['amount'] ?? '' }}">
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <label for="payment_gateway" class="col-sm-2 col-form-label">Payment Gateway:</label>
                            <div class="col-sm-10">
                                <input type="text" id="payment_gateway" name="payment_gateway" class="form-control" placeholder="Enter payment gateway" value="{{ $data['payment_gateway'] ?? '' }}">
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <label for="transaction_id" class="col-sm-2 col-form-label">Transaction ID:</label>
                            <div class="col-sm-10">
                                <input type="text" id="transaction_id" name="transaction_id" class="form-control" placeholder="Enter transaction ID" value="{{ $data['transaction_id'] ?? '' }}">
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <label for="status" class="col-sm-2 col-form-label">Status:</label>
                            <div class="col-sm-10">
                                @php
                                    $status = $data['status'] ?? '';
                                @endphp
                                <select id="status" name="status" class="form-control">
                                    <option value="">Select status</option>
                                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="success" {{ $status == 'success' ? 'selected' : '' }}>Success</option>
                                    <option value="failed" {{ $status == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>
                        </div>
        
                        <div class="form-group row">
                            <label for="timestamp" class="col-sm-2 col-form-label">Timestamp:</label>
                            <div class="col-sm-10">
                                <input type="date" id="timestamp" name="timestamp" class="form-control" value="{{ $data['timestamp'] ?? '' }}">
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
                                <th>User</th>
                                <th>Email</th>
                                <th>Amount</th>
                                <th>Payment Gateway</th>
                                <th>Transaction ID</th>
                                <th>Status</th>
                                <th>Timestamp</th>
                            </tr>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->id }}</td>
                            <td>{{ $transaction->user->fname ??'' }}</td>
                            <td>{{ $transaction->email }}</td>
                            <td>{{ $transaction->amount }}</td>
                            <td>{{ $transaction->payment_gateway }}</td>
                            <td>{{ $transaction->transaction_id }}</td>
                            <td>{{ $transaction->status }}</td>
                            <td>{{ $transaction->timestamp }}</td>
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
