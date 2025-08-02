@extends('layouts.admin')

@section('content')
<div class="container">
  <h1 class="mb-4">All Leave Requests</h1>
  <table class="table table-bordered table-striped">
    <thead class="table-light">
      <tr>
        <th>User Name</th>
        <th>Title</th>
        <th>Status</th>
        <th style="width:100px">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($leaves as $leave)
        <tr>
          <td>{{ $leave->user?->name ?? '— no user —' }}</td>
          <td>{{ $leave->title }}</td>
          <td>
            <span class="badge 
              @if($leave->status==='Pending') bg-warning
              @elseif($leave->status==='Approved') bg-success
              @else bg-danger @endif">
              {{ $leave->status }}
            </span>
          </td>
          <td>
            <a href="{{ route('leave.show',$leave) }}"
               class="btn btn-sm btn-primary">
              View
            </a>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="text-center">No leave requests found.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
