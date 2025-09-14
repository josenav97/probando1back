@extends('admin.layouts.master')

@section('main-content')
<div class="container-fluid">
    <h1>Accepted AI Event Proposals</h1>

    @foreach($proposals as $city => $events)
        <h3>{{ $city }}</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date/Time</th>
                    <th>Price</th>
                    <th>Where</th>
                    <th>Max People</th>
                    <th>Images</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                    <tr>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->event_start_date_time }} <br> to {{ $event->event_end_date_time }}</td>
                        <td>{{ $event->price == 0 ? 'FREE' : '$' . $event->price }}</td>
                        <td>{{ $event->where }}</td>
                        <td>{{ $event->max_people }}</td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                @foreach(json_decode($event->images_json ?? '[]') as $img)
                                    <img src="{{ asset('storage/' . $img) }}" width="50" class="img-thumbnail" />
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</div>
@endsection
