<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <!-- Page Title -->
    <div class="mb-4">
        <h2 class="fw-bold">To-Do Dashboard</h2>
        <p class="text-muted">Manage your daily tasks efficiently.</p>
    </div>


    <!-- Statistics -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Tasks</h6>
                    <h2 class="fw-bold">
                        {{ $todos->count() }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-success">Completed Tasks</h6>
                    <h2 class="fw-bold text-success">
                        {{ $todos->where('status','completed')->count() }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-danger">Pending Tasks</h6>
                    <h2 class="fw-bold text-danger">
                        {{ $todos->where('status','pending')->count() }}
                    </h2>
                </div>
            </div>
        </div>

    </div>


    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <!-- Add Task Container -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-primary text-white">
            Add Task
        </div>

        <div class="card-body">

            <p class="text-muted">
                Create a new task and organize your activities.
            </p>

            <a href="{{ route('todos.create') }}"
               class="btn btn-primary">
                + Create Task
            </a>

        </div>

    </div>


    <!-- Task List Container -->
    <div class="card shadow-sm border-0">

        <div class="card-header bg-dark text-white">
            Task List
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                    </thead>

                    <tbody>

                    @forelse($todos as $todo)

                        <tr>

                            <td>
                                <strong>{{ $todo->title }}</strong>
                            </td>

                            <td>

                                @if($todo->priority == 'high')
                                    <span class="badge bg-danger">
                                        High
                                    </span>

                                @elseif($todo->priority == 'medium')
                                    <span class="badge bg-warning text-dark">
                                        Medium
                                    </span>

                                @else
                                    <span class="badge bg-success">
                                        Normal
                                    </span>
                                @endif

                            </td>

                            <td>

                                @if($todo->status == 'completed')
                                    <span class="badge bg-success">
                                        Completed
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Pending
                                    </span>
                                @endif

                            </td>

                            <td>
                                {{ $todo->due_date }}
                            </td>

                            <td>

                                <a href="{{ route('todos.edit', $todo) }}"
                                   class="btn btn-primary btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('todos.destroy', $todo) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this task?')">

                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No tasks found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>