@extends('admin.layouts.master')

@section('main-content')
<section class="content-header">
  <div class="container-fluid">
    <h2>
  Report History: 
  <a href="{{ route('super.admin.users.show', $user->id) }}">
    {{ $user->fname }} ({{ $user->email }})
  </a>
</h2>

  </div>
</section>

<section class="content">
  <div class="card">
    <div class="card-body">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Event</th>
            <th>Reporter</th>
            <th>Email</th>
            <th>Reason</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reports as $report)
            <tr>
              <td><a href="{{ route('super.admin.events.show', $report->event_id) }}" target="_blank">{{ $report->event_title }}</a></td>
              <td>{{ $report->reporter_name }}</td>
              <td>{{ $report->reporter_email }}</td>
              <td>{{ $report->reason }}</td>
              <td>{{ \Carbon\Carbon::parse($report->created_at)->format('d/m/Y H:i') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center">No reports found for this user.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <a href="{{ route('super.admin.user-reports.index') }}" class="btn btn-secondary mt-3">← Back to list</a>
    </div>
  </div>
</section>
@endsection
