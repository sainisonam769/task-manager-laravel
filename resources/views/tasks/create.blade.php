@extends('layouts.app')

@section('content')

<div class="container mt-5 d-flex justify-content-center">

    <div class="card shadow" style="width:650px; border-radius:10px;">

        <!-- Header -->
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Create Task</h5>
        </div>

        <!-- Body -->
        <div class="card-body">

            <form id="taskForm">
                @csrf

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label">Task Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter task name">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <!-- Row -->
                <div class="row">

                    <!-- DateTime -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Deadline</label>
                        <input type="datetime-local" name="due_date" class="form-control">
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="0">Pending</option>
                            <option value="1">Completed</option>
                        </select>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                    <button type="submit" class="btn btn-success">
                        Save Task
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- AJAX SCRIPT -->
<script>
document.getElementById('taskForm').addEventListener('submit', function(e){

    e.preventDefault();

    let formData = new FormData(this);

    fetch("{{ route('tasks.store') }}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if(data.success){

            Swal.fire({
                title: 'Success',
                text: 'Task created successfully',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });

            document.getElementById('taskForm').reset();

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