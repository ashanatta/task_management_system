@extends('layouts.admin')

@section('title', 'Attandace')

@section('content')
  <h2 class="mb-4">Attandace</h2>

  <div class="table-responsive">
    <table id="attandance-table" class="table table-striped table-hover align-middle">
      <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Status</th>
            <th>Marked At</th>
          </tr>
      </thead>
      <tbody>
        @forelse($attendances as $i => $attendance)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $attendance->user->name ?? '—' }}</td>
            <td>
              @if($attendance->status === 'P')
                <span class="badge bg-success">Present</span>
              @elseif($attendance->status === 'L')
                <span class="badge bg-warning text-dark">Late</span>
              @else
                <span class="badge bg-danger">Absent</span>
              @endif
            </td>
            <td>{{ $attendance->created_at->format('Y‑m‑d H:i') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="text-center">No attendance records found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
    <script>
        $(document).ready(function() {
            $('#attandance-table').DataTable();
        });
    </script>
  </div>
@endsection
