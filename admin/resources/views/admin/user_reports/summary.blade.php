@extends('admin.layouts.master')

@section('main-content')
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Reported Users</h1>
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
            <th>Name</th>
            <th>Email</th>
            <th>Total Reports</th>
            <th>First Report</th>
            <th>Last Report</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reports as $key => $report)
            <tr>
              <td>{{ $key + 1 }}</td>
              <td>
              <a href="{{ route('super.admin.users.show', $report->user_id) }}">
                {{ $report->fname }}
              </a>
            </td>
            <td>
              <a href="{{ route('super.admin.users.show', $report->user_id) }}">
                {{ $report->email }}
              </a>
            </td>

              <td>{{ $report->total_reports }}</td>
              <td>{{ \Carbon\Carbon::parse($report->first_report)->format('d/m/Y H:i') }}</td>
              <td>{{ \Carbon\Carbon::parse($report->last_report)->format('d/m/Y H:i') }}</td>
              <td>
                <a href="{{ route('super.admin.user-reports.show', $report->user_id) }}" class="btn btn-sm btn-secondary mb-1">
                  View Reports
                </a>
               <form action="{{ route('super.admin.user-reports.action', $report->user_id) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" name="decision" value="kept" class="btn btn-sm btn-success mb-1">Keep</button>
                  <button type="submit" name="decision" value="removed" class="btn btn-sm btn-danger mb-1"
                    onclick="return confirm('Are you sure to remove this user?')">Remove</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center">No users reported yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</section>
@endsection
