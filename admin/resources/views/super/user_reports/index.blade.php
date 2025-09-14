@extends('layouts.super')

@section('content')
<div class="container">
    <h2 class="mb-4">User Reports</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Event</th>
                <th>Reported User</th>
                <th>Reporter</th>
                <th>Reason</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
                <tr>
                    <td>{{ $report->event_title }}</td>
                    <td>{{ $report->reported_name }}</td>
                    <td>{{ $report->reporter_name }}</td>
                    <td>{{ $report->reason }}</td>
                    <td>{{ 
\Carbon\Carbon::parse($report->created_at)->format('d/m/Y H:i') 
}}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No reports found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $reports->links() }}
</div>
@endsection

