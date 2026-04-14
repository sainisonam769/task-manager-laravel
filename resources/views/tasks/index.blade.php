@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">My Tasks</h4>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            + Add Task
        </a>
    </div>

    <!-- Filter -->
    <form method="GET" class="mb-3">
        <select name="status" onchange="this.form.submit()" class="form-select w-25">
            <option value="">All Tasks</option>
            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Pending</option>
            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Completed</option>
        </select>
    </form>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">

                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th class="text-start">Task</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($tasks as $task)
                    <tr>

                        <td class="text-center">{{ $loop->iteration }}</td>

                        <!-- Title + Description -->
                        <td class="text-start">
                            <strong>{{ $task->title }}</strong>

                            <p class="mb-0 text-muted small">
                                {{ \Illuminate\Support\Str::limit($task->description, 40) }}

                                @if(strlen($task->description) > 40)
                                    <a href="#" onclick="showFullDesc('{{ $task->description }}')">
                                        Read More
                                    </a>
                                @endif
                            </p>
                        </td>

                        <!-- Status -->
                        <td class="text-center">

                            <div class="d-flex flex-column align-items-center gap-1">

                                <!-- Dropdown -->
                                <select class="form-select form-select-sm"
                                    onchange="updateStatus({{ $task->id }}, this.value)">

                                    <option value="0" {{ $task->status == 0 ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="1" {{ $task->status == 1 ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                </select>

                                <!-- Badge -->
                                <span class="badge 
                                    {{ $task->status ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $task->status ? 'Completed' : 'Pending' }}
                                </span>

                            </div>

                        </td>

                        <!-- Date -->
                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y h:i A') }}
                        </td>

                        <!-- Actions -->
                        <td class="text-center">
                            <a href="{{ route('tasks.edit', $task->id) }}" 
                               class="btn btn-sm btn-warning">Edit</a>

                            <button onclick="deleteTask({{ $task->id }}, this)" 
                                class="btn btn-sm btn-danger">Delete</button>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No Tasks Found</td>
                    </tr>
                @endforelse

                </tbody>

            </table>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $tasks->links() }}
            </div>

        </div>
    </div>

</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Update Status -->
<script>
function updateStatus(id, status){

    fetch('/tasks/' + id + '/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            status: status
        })
    })
    .then(res => res.json())
    .then(data => {

        Swal.fire({
            title: 'Status Updated',
            icon: 'success',
            timer: 1000,
            showConfirmButton: false
        });

        location.reload(); // refresh for badge update
    });

}
</script>

<!-- Delete -->
<script>
function deleteTask(id, el){

    Swal.fire({
        title: 'Are you sure?',
        text: "This task will be deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {

        if (result.isConfirmed) {

            fetch('/tasks/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            el.closest('tr').remove();

            Swal.fire('Deleted!', '', 'success');
        }
    });
}
</script>

<!-- Description Popup -->
<script>
function showFullDesc(desc){

    Swal.fire({
        title: 'Task Description',
        text: desc,
        icon: 'info'
    });

}
</script>

@endsection