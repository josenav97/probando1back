@extends('admin.layouts.master')
@section('main-content')
@php
    $super = auth('super_admin')->check() ? 'super.' : '';
@endphp
    <!-- Main content -->
    <section class="content">
        <!-- /.content-header -->
        @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="container-fluid pt-3">
            <!-- Small boxes (Stat box) -->
            <div class="card">
                <div class="card-header bg-primary">
                  <h3 class="card-title">Edit Project</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form method="POST" action="{{ route($super.'admin.projects.update', $project->id) }}" enctype="multipart/form-data">
                    @csrf
            
                    @method('PUT')
                  <div class="card-body">

                    <div class="form-group">
                        <label for="seller_id">Select Seller</label>
                        <select class="form-control" id="seller_id" name="seller_id" required>
                            <option value="" disabled selected>Select Seller</option>
                            @php
                                $selectedSellerId = null;
                            @endphp
                            @isset($project)
                                @php
                                    $selectedSellerId = $project->seller_id;
                                @endphp
                            @endisset
                            @foreach($users as $seller)
                            <option value="{{ $seller->id }}" {{ $seller->id == $selectedSellerId ? 'selected' : '' }}>
                                {{ $seller->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
               
                    <div class="form-group">
                        <label for="project_name">Project Title</label>
                        <input type="text" class="form-control" id="project_name" name="project_name" placeholder="Project Title" value="{{ isset($project) ? $project->project_name : old('project_name') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="about_project">About Project</label>
                        <textarea class="form-control" id="about_project" name="about_project" rows="4" required>{{ isset($project) ? $project->about_project : old('about_project') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="project_price">Project Price</label>
                        <input type="text" class="form-control" id="project_price" name="project_price" placeholder="Project Price" value="{{ isset($project) ? $project->project_price : old('project_price') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="full_amount">Full Amount</label>
                        <input type="text" class="form-control" id="full_amount" name="full_amount" placeholder="Full Amount" value="{{ isset($project) ? $project->full_amount : old('full_amount') }}">
                    </div>
                    <div class="form-group">
                        <label for="attached_files">Attached File</label>
                        <input type="file" class="form-control-file" id="attached_files" name="attached_files[]" multiple>
                    </div>
                    @isset($project)
                        <div class="row">
                            @if ($project->projectImgs)
                            @foreach ($project->projectImgs as $img)
                                    <div class="col-3">
                                        <img src="{{ asset('storage/'.$img->file_path) }}" alt="" srcset="" class="img-fluid">
                                        <a href="{{ route($super.'admin.projects.img.remove',$img->id) }}">Remove</a>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @endisset
                  </div>
                 
                  <!-- /.card-body -->
                  <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Upload</button>
                  </div>
                </form>
                <hr>
                <div class="card-header">
                  <div class="row">
                      <div class="col-sm-6">
                          <h3 class="card-title">Add Milestone</h3>
                      </div>
                      <div class="col-sm-6">
                          <div class="float-sm-right">
                              <div class="breadcrumb-item">
                                  <a class="btn btn-sm btn-success" onclick="addMilestone()">Add</a>
                              </div>
                          </div>
                      </div>
                  </div>
                </div>
                <div id="milestone">
                  @foreach ($milestones as $l => $milestone) 
                  @if ($l)
                  <hr>
                  @endif
                  <form action="{{ route($super.'admin.milestones.update',$milestone->id) }}" method="post">
                    @csrf
                      @method('PUT')
                      <div class="card-body">
                          <div class="form-group">
                        <label for="milestone_title">Milestone Titile</label>
                        <input type="text" class="form-control" id="milestone_title" value="{{$milestone->milestone_title}}" name="milestone_title" placeholder="Enter milestone title" required>
                    </div>
                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input type="date" class="form-control" id="start_date" value="{{$milestone->start_date}}" name="start_date">
                    </div>
                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="date" class="form-control" id="end_date" value="{{$milestone->end_date}}" name="end_date">
                      </div>
                      <div class="form-group">
                        <label for="amount">Amount</label>
                        <input type="number" class="form-control" id="amount" value="{{$milestone->amount}}" name="amount" placeholder="Enter amount" required>
                      </div>
                      <div class="form-group">
                          <button  type="submit" class="btn btn-sm btn-primary">Update</button>
                      </div>
                  </div>
                  </form>
                  @endforeach
                </div>
              </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
    <script>
        function addMilestone() {
             var milestoneHTML = `<form action="{{ route($super.'admin.milestones.store')}}" method="POST"> 
                                    @csrf
                                    <input type="hidden" name="project_id" value="{{ $project->id}}">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="milestone_title">Milestone Title</label>
                                            <input type="text" class="form-control" id="milestone_title" name="milestone_title" placeholder="Enter milestone title" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="start_date">Start Date</label>
                                            <input type="date" class="form-control" id="start_date" name="start_date">
                                        </div>
                                        <div class="form-group">
                                            <label for="end_date">End Date</label>
                                            <input type="date" class="form-control" id="end_date" name="end_date">
                                        </div>
                                        <div class="form-group">
                                            <label for="amount">Amount</label>
                                            <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount" required>
                                        </div>
                                        <div class="form-group">
                                            <button  type="submit" class="btn btn-sm btn-success">Submit</button>
                                        </div>
                                    </div>
                                </form>`;
 
             // Create a temporary container element
             var tempContainer = document.createElement('div');
             // Set the innerHTML of the container to your milestone HTML
             tempContainer.innerHTML = milestoneHTML;
             // Append the first child of the container (which is your milestone element) to the 'milestone' element
             var hr = document.createElement('hr');
             document.getElementById('milestone').appendChild(hr);
             document.getElementById('milestone').appendChild(tempContainer.firstChild);
                 // Append hr tag
         }
 
     </script>
@endsection
