<!DOCTYPE html>
<html>
<head>
    <title>Todo App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2 class="mb-4 text-center">Todo List</h2>

<a href="{{ route('todos.create') }}" class="btn btn-primary mb-3">Add Todo</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>Title</th>
    <th>Description</th>
    <th>Status</th>
    <th width="150">Actions</th>
</tr>
</thead>

<tbody>
@foreach($todos as $todo)
<tr>
    <td>{{ $todo->title }}</td>
    <td>{{ $todo->description }}</td>
    <td>
        @if($todo->is_completed)
            <span class="badge bg-success">Completed</span>
        @else
            <span class="badge bg-warning text-dark">Pending</span>
        @endif
    </td>
    <td>
        <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-sm btn-info">Edit</a>

        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>

</body>
</html>
