@extends('layouts.employee')

@section('content')
    <div class="container my-5">
        <div class="card shadow-sm rounded-2">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Attendance</h4>
            </div>
            <div class="card-body">
                <form id="attendance-form" method="POST" action="{{ route('leave.store') }}">
                    @csrf
                    <input type="hidden" name="status" value="Pending">
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                    <div class="row mb-3">
                        <label for="title" class="col-md-2 col-form-label">Title</label>
                        <div class="col-md-10">
                            <input type="text" name="title" id="title" value="{{ old('title') }}"
                                class="form-control @error('title') is-invalid @enderror" placeholder="Enter leave title"
                                required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="start_date" class="col-md-2 col-form-label">Start Date</label>
                        <div class="col-md-4">
                            <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}"
                                class="form-control @error('start_date') is-invalid @enderror" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <label for="end_date" class="col-md-2 col-form-label">End Date</label>
                        <div class="col-md-4">
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}"
                                class="form-control @error('end_date') is-invalid @enderror" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="description" class="col-md-2 col-form-label">Description</label>
                        <div class="col-md-10">
                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror" placeholder="Describe the reason for leave"
                                required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-2 offset-md-10 d-flex align-items-end">
                            <button type="submit" id="submitBtn" class="btn btn-success w-100">
                                Apply Leave
                            </button>
                        </div>
                    </div>
                </form>


                <hr>

                <h5 class="mt-4">Attendance List</h5>
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($leaves as $index => $leave)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $leave->title ?? 'N/A' }}</td>
                                <td>{{ $leave->status ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
