<!DOCTYPE html>
<html>
<head>
    <title>Edit Todo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2 class="mb-4">Edit Todo</h2>

<form action="{{ route('todos.update', $todo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" value="{{ $todo->title }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ $todo->description }}</textarea>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_completed" class="form-check-input" {{ $todo->is_completed ? 'checked' : '' }}>
        <label class="form-check-label">Mark as Completed</label>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('todos.index') }}" class="btn btn-secondary">Back</a>
</form>

</body>
</html>
