@extends('layouts.employee')

@section('content')
    <div class="container my-5">
        <div class="card shadow-sm rounded-2">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Attendance</h4>
            </div>
            <div class="card-body">
                <form id="attendance-form" method="POST" action="{{ route('attendances.store') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Employee Name</label>
                            <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                            <input type="text" value="{{ Auth::user()->name }}" class="form-control" readonly>
                        </div>
                        <div class="col-md-4">
                            <label for="attendanceStatus" class="form-label">Status</label>
                            <select id="attendanceStatus" name="status" class="form-select" required>
                                <option value="">Select</option>
                                <option value="P" id="optionP">P (Present)</option>
                                <option value="L">L (Late)</option>
                                <option value="A" id="optionA">A (Absent)</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" id="submitBtn" class="btn btn-success w-100">Mark</button>
                        </div>
                    </div>
                </form>

                <hr>

                <h5 class="mt-4">Attendance List</h5>
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attendances as $index => $attendance)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $attendance->user->name ?? 'N/A' }}</td>
                                <td>{{ $attendance->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const now = new Date();
            const hours = now.getHours();
            const optionP = document.getElementById('optionP');
            const optionA = document.getElementById('optionA');
            const statusSelect = document.getElementById('attendanceStatus');
            const submitBtn = document.getElementById('submitBtn');

            if (hours >= 11 && hours < 17) {
                // Disable "Present" after 11 AM
                optionP.disabled = true;
            }

            if (hours >= 17) {
                // After 5 PM, auto-select Absent and disable selection
                statusSelect.value = 'A';
                statusSelect.disabled = true;
                submitBtn.disabled = false; // still allow to submit
            }
        });
    </script>
@endsection
