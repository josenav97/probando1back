@extends('admin.layouts.master')
@section('main-content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>User Details</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="card card-primary">
                <!-- /.card-header -->
                <!-- form start -->
                    <div class="card-header">
                        <h5>User Details</h5>
                    </div>
                    <div class="card-body">

                        <!-- Role -->
                        <div class="form-group">
                            <label for="type">{{ __('Role') }}</label>
                            <p>{{ isset($user) ? ucfirst($user->type) : 'N/A' }}</p>
                        </div>

                        <!-- Name -->
                        <div class="form-group">
                            <label for="name">{{ __('Name') }}</label>
                            <p>{{ isset($user) ? $user->name : 'N/A' }}</p>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">{{ __('E-Mail Address') }}</label>
                            <p>{{ isset($user) ? $user->email : 'N/A' }}</p>
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="description">{{ __('Description') }}</label>
                            <p>{{ isset($user) ? $user->description : 'N/A' }}</p>
                        </div>

                        <!-- About -->
                        <div class="form-group">
                            <label for="about">{{ __('About') }}</label>
                            <p>{{ isset($user) ? $user->about : 'N/A' }}</p>
                        </div>

                        <!-- Phone Number -->
                        <div class="form-group">
                            <label for="phone_number">{{ __('Phone Number') }}</label>
                            <p>{{ isset($user) ? $user->phone_number : 'N/A' }}</p>
                        </div>

                        <!-- Profile Picture -->
                        <div class="form-group">
                            <label for="profile_pic">{{ __('Profile Picture') }}</label>
                            @isset($user->profile_pic)
                                <br>
                                <img src="{{ asset('storage/' . $user->profile_pic) }}" alt="" height="150px"
                                    class="border border-dark">
                            @else
                                <p>No profile picture</p>
                            @endisset
                        </div>
                    </div>
            </div>
            <h5>Project Posted List</h5>
            <!-- /.row -->
            <ul class="list-group list-group-flush">
                @foreach ($user->projects as $project)
                <li class="list-group-item mb-1">
                    {{$project->project_name}}
                    <div class="float-right">
                        <a href="{{route('project.show',$project->id)}}"><i class="fas fa-eye">
                        </i></a>
                    </div>
                </li>
                @endforeach
            </ul>
            <h5>Worked Project List</h5>
            <ul class="list-group list-group-flush">
                @foreach ($user->projects_done as $project)
                <li class="list-group-item mb-1">
                    {{$project->project_name}}
                    <div class="float-right">
                        <a href="{{route('project.show',$project->id)}}"><i class="fas fa-eye">
                        </i></a>
                    </div>
                </li>
                @endforeach
            </ul>
        </div><!-- /.container-fluid -->
    </section>
@endsection
