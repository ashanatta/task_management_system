@extends('layouts.admin')

@section('content')
<div class="container">
  <h1 class="mb-4">Leave Details</h1>

  <div class="card mb-4">
    <div class="card-header">
      <strong>{{ $leave->title }}</strong>
      <span class="text-muted">by {{ $leave->user->name }}</span>
    </div>
    <div class="card-body">
      <p><strong>Status:</strong> {{ $leave->status }}</p>
      <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($leave->start_date)->format('Y-m-d') }}</p>
      <p><strong>End Date:</strong> {{ \Carbon\Carbon::parse($leave->end_date)->format('Y-m-d') }}</p>
      <hr>
      <p><strong>Description:</strong><br>{{ $leave->description }}</p>
    </div>
    <div class="card-footer">
      <a href="{{ route('leave.recoard') }}" class="btn btn-secondary">Back to List</a>

      @if($leave->status === 'Pending')
        <form action="{{ route('leave.approve', $leave) }}"
              method="POST" class="d-inline">
          @csrf @method('PATCH')
          <button class="btn btn-success">Approve</button>
        </form>

        <form action="{{ route('leave.reject', $leave) }}"
              method="POST" class="d-inline">
          @csrf @method('PATCH')
          <button class="btn btn-danger">Reject</button>
        </form>
      @endif
    </div>
  </div>
</div>
@endsection
