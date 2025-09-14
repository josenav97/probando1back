@extends('admin.layouts.master')
@section('main-content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Project Detail</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- Main content -->
    <section class="content">
        <!-- /.content-header -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="card card-primary">
                <div class="card-header">
                    <h5>Project Detail</h5>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <label for="seller_id">Select Seller</label>
                        <p>{{ isset($project) ? $project->seller->name : 'N/A' }}</p>
                    </div>

                    <div class="form-group">
                        <label for="project_name">Project Title</label>
                        <p>{{ isset($project) ? $project->project_name : 'N/A' }}</p>
                    </div>

                    <div class="form-group">
                        <label for="about_project">About Project</label>
                        <p>{{ isset($project) ? $project->about_project : 'N/A' }}</p>
                    </div>

                    <div class="form-group">
                        <label for="project_price">Project Price</label>
                        <p>{{ isset($project) ? $project->project_price : 'N/A' }}</p>
                    </div>

                    <div class="form-group">
                        <label for="attached_files">Attached File(s)</label>
                        @isset($project->projectImgs)
                            <div class="row">
                                @foreach ($project->projectImgs as $img)
                                    <div class="col-3">
                                        <img src="{{ asset('storage/' . $img->file_path) }}" alt="" srcset=""
                                            class="img-fluid">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p>No attached files</p>
                        @endisset
                    </div>

                </div>
            </div>
            <!-- /.row -->
            <div class="row">
                @isset($project->seller)    
                <div class="col-6">
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Name : {{$project->seller->name}} ( seller )</h5>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Email : {{$project->seller->email}}</li>
                                    <li class="list-group-item">Contact No. :{{$project->seller->phone_number}}</li>
                                </ul>
                                <div class="card-body">
                                    <a href="{{ route('user.detail.admin',$project->seller_id)}}" class="card-link">Card link</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            @if($project->seller->profile_pic)
                            <img class="card-img-top" src="{{asset('storage/'.$project->seller->profile_pic)}}" alt="Card image cap">
                            @endif
                        </div>
                    </div>
                    
                </div>
                @endisset
                @isset($project->buyer)    
                <div class="col-6">
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Name : {{$project->buyer->name}} ( buyer )</h5>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Email : {{$project->buyer->email}}</li>
                                    <li class="list-group-item">Contact No. :{{$project->buyer->phone_number}}</li>
                                </ul>
                                <div class="card-body">
                                    <a href="{{ route('user.detail.admin',$project->user_id)}}" class="card-link">Card link</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            @if($project->buyer->profile_pic)
                            <img class="card-img-top" src="{{asset('storage/'.$project->buyer->profile_pic)}}" alt="Card image cap">
                            @endif
                        </div>
                    </div>
                    
                </div>
                @endisset
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
