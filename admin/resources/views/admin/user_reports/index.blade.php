@extends('admin.layouts.master')

@section('main-content')
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>User Reports</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="card">
    <div class="card-body p-0">
      <table class="table table-bordered table-hover table-striped mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Event</th>
            <th>Reported User</th>
            <th>Reported Email</th>
            <th>Reporter</th>
            <th>Reporter Email</th>
            <th>Reason</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reports as $key => $report)
            <tr>
              <td>{{ $key + 1 }}</td>
              <td>{{ $report->event_title }}</td>
              <td>{{ $report->reported_name }}</td>
              <td>{{ $report->reported_email }}</td>
              <td>{{ $report->reporter_name }}</td>
              <td>{{ $report->reporter_email }}</td>
              <td>{{ $report->reason }}</td>
              <td>{{ \Carbon\Carbon::parse($report->created_at)->format('d/m/Y H:i') }}</td>
              <td class="text-nowrap">
                <a href="{{ route('super.admin.users.show', $report->reported_user_id) }}" class="btn btn-sm btn-secondary mb-1">
                  👤 Reported
                </a>
                <a href="{{ route('super.admin.users.show', $report->reporter_id) }}" class="btn btn-sm btn-info mb-1">
                  👤 Reporter
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center">No user reports found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      @if($reports->lastPage() > 1)
        <div class="card-footer d-flex justify-content-between align-items-center">
          {{ $reports->links() }}
        </div>
      @endif
    </div>
  </div>
</section>
@endsection
