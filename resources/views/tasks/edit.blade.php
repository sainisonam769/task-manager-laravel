@extends('layouts.app')

@section('content')

<div class="container mt-5 d-flex justify-content-center">

    <div class="card shadow" style="width:650px; border-radius:10px;">

        <!-- Header -->
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Task</h5>
        </div>

        <!-- Body -->
        <div class="card-body">

            <form id="editForm">
                @csrf
                <input type="hidden" name="_method" value="PUT"> <!-- ✅ FIX -->

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label">Task Title</label>
                    <input type="text" name="title" 
                        value="{{ $task->title }}" 
                        class="form-control">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $task->description }}</textarea>
                </div>

                <!-- Row -->
                <div class="row">

                    <!-- DateTime -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Deadline</label>
                        <input type="datetime-local" name="due_date"
                            value="{{ \Carbon\Carbon::parse($task->due_date)->format('Y-m-d\TH:i') }}"
                            class="form-control">
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="0" {{ $task->status == 0 ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="1" {{ $task->status == 1 ? 'selected' : '' }}>
                                Completed
                            </option>
                        </select>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                        ← Back
                    </a>

                    <button type="submit" class="btn btn-success">
                        Update Task
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- AJAX -->
<script>
document.getElementById('editForm').addEventListener('submit', function(e){

    e.preventDefault();

    let formData = new FormData(this);

    fetch("{{ route('tasks.update', $task->id) }}", {
        method: "POST", // 👈 रहेगा POST (Laravel internally PUT करेगा)
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if(data.success){

            Swal.fire({
                title: 'Updated!',
                text: 'Task updated successfully',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });

            setTimeout(() => {
                window.location.href = "{{ route('tasks.index') }}";
            }, 1500);

        } else {

            let errors = '';

            for (let field in data.errors) {
                errors += data.errors[field][0] + '<br>';
            }

            Swal.fire({
                title: 'Validation Error',
                html: errors,
                icon: 'warning'
            });

        }

    })
    .catch(() => {

        Swal.fire({
            title: 'Error',
            text: 'Something went wrong',
            icon: 'error'
        });

    });

});
</script>

@endsection