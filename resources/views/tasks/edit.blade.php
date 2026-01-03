<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>

<h2>Edit Task</h2>

<form method="POST" action="{{ route('tasks.update', $task) }}">
    @csrf
    @method('PUT')

    <input name="title" value="{{ $task->title }}" required>
    <input name="description" value="{{ $task->description }}">
    
    <select name="priority">
        @foreach (['Low','Medium','High'] as $p)
            <option {{ $task->priority === $p ? 'selected' : '' }}>{{ $p }}</option>
        @endforeach
    </select>

    <select name="status">
        <option {{ $task->status === 'Pending' ? 'selected' : '' }}>Pending</option>
        <option {{ $task->status === 'Completed' ? 'selected' : '' }}>Completed</option>
    </select>

    <button type="submit">Update</button>
</form>

</body>
</html>
