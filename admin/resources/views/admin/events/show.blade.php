@extends('admin.layouts.master')
@section('main-content')
{{-- @dd($event->likedBy,$event->user) --}}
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
                    <h2>Event Details</h2>
                </div>
                <div class="card-body">
                    <ul class="user-info">
                        <li><strong>Title:</strong> {{ $event->title }}</li>
                        <li><strong>Event Start Date/Time:</strong> {{ $event->event_start_date_time }}</li>
                        <li><strong>Event End Date/Time:</strong> {{ $event->event_end_date_time }}</li>
                        <li><strong>Location ID:</strong> {{ $event->location_id }} ({{ $event->location->city ??'' }})</li>
                        <li><strong>User:</strong> {{ $event->user->fname ??''}}</li>
                        <li><strong>Likes:</strong> {{ count($event->likedBy) ??''}}</li>
                        <li><strong>Dislikes:</strong> {{ count($event->disLikedBy) ??''}}</li>
                        <li><strong>Status:</strong> {{ $event->status ? 'Active' : 'Inactive' }}</li>
                       <li><strong>Max People:</strong> {{ is_countable($event->max_people) ? count($event->max_people) : $event->max_people }}</li>
                        <div class="row">
                            @foreach ($event->imgs as $image)
                            <div class="col-md-2">
                                <div class="card mb-2 shadow-sm">
                                 <img src="{{ 'https://activit.me/public/' . $image->image_path }}" class="card-img-top" alt="...">

                                    <div class="card-body">
                                        <p class="card-text">{{$image->image_path }}</p>
                                    </div>
                                     <form action="{{ route('super.admin.delete.event.img',$image->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100">Remove</button>
                            </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                    
                </div>
                </div>
            </div>
            <form action="{{ route('super.admin.view.chat') }}" method="POST">
                @csrf
                <input type="hidden" name="event_id" value="{{$event->id}}">
                <div class="row">
                    <div class="col-3">
                        <div class="card">
                            @if($event->user)
                            @if($event->user->profile_pic)
                        <img src="{{ 'https://activit.me/public/' . $event->user->profile_pic }}" class="card-img-top" alt="Profile Picture">
     @else
                            <img src="https://as1.ftcdn.net/v2/jpg/03/46/83/96/1000_F_346839683_6nAPzbhpSkIpb8pmAwufkC7c5eD7wYws.jpg" class="card-img-top" alt="Default Profile Picture">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">
                                    {{ $event->user->fname }} {{ $event->user->lname }}
                                    <input type="checkbox" name="chat_user[]" value="{{ $event->user->id }}">
                                </h5>
                                <p class="card-text"><strong>Email:</strong> {{ $event->user->email }}</p>
                                <p class="card-text"><strong>Phone:</strong> {{ $event->user->phone }}</p>
                                <p class="card-text"><strong>Status:</strong> {{ $event->user->status == 1 ? 'Active' : 'Inactive' }}</p>
                                <p class="card-text"><strong>Interests:</strong> {{ $event->user->interests_text }}</p>
                                <p class="card-text"><strong>About:</strong> {{ $event->user->about }}</p>
                            </div>
                            <div class="card-footer text-muted">
                                <p class="mb-0"><strong>Joined:</strong> {{ $event->user->created_at->format('Y-m-d') }}</p>
                                <p class="mb-0"><strong>Last Updated:</strong> {{ $event->user->updated_at->format('Y-m-d') }}</p>
                            </div>
                            @else
                            <div class="card-body">
                                <p class="card-text text-danger">User information is not available for this event.</p>
                            </div>
                            @endif
                        </div>

                    </div>
                    <div class="col-9">
                        <div class="card">
                            <div class="card-body">
                                <h3>Liked User List</h3>
                                <hr>
                                <ul class="list-group list-group-flush mt-1">
                                    @foreach ($event->likedBy ?? [] as $likedUser)
                                    @if ($likedUser->user && $likedUser->user->id !== $event->user->id)
                                    <li class="list-group-item">
                                        <input type="checkbox" name="chat_user[]" value="{{ $likedUser->user->id }}" class="mx-3">
                                        {{ $likedUser->user->fname }} {{ $likedUser->user->lname }}
                                    </li>
                                    @endif
                                    @endforeach
                                </ul>

                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">View Chat</button>
                    </div>
                </div>
            </form>

        </div>

    </div>
</div>
</div>

@endsection