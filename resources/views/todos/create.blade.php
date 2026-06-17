<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Create New Task</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('todos.store') }}" method="POST">

                        @csrf

                        @include('todos.form')

                    </form>

                </div>

                <div class="card-footer bg-white">
                    <a href="{{ route('todos.index') }}"
                       class="btn btn-secondary">
                        Back
                    </a>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>