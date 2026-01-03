<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="container">
    <h1>Task Manager</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Add Task -->
    <form method="POST" action="{{ route('tasks.store') }}" class="task-form compact">
        @csrf
        <input type="text" name="title" placeholder="Title" required>
        <input type="text" name="description" placeholder="Description">
        <select name="priority">
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
        </select>
        <button type="submit">Add</button>
    </form>

    <!-- Task Table -->
    <table class="task-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Priority</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>

        @forelse ($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td class="muted">{{ $task->description }}</td>

                <!-- Priority -->
                <td>
                    <form method="POST" action="{{ route('tasks.update', $task) }}">
                        @csrf
                        @method('PATCH')
                        <div class="pill priority {{ strtolower($task->priority) }}">
                            <select name="priority" onchange="this.form.submit()">
                                @foreach (['Low','Medium','High'] as $p)
                                    <option value="{{ $p }}" {{ $task->priority === $p ? 'selected' : '' }}>
                                        {{ $p }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </td>

                <!-- Status -->
                <td>
                    <form method="POST" action="{{ route('tasks.update', $task) }}">
                        @csrf
                        @method('PATCH')
                        <div class="pill status {{ strtolower($task->status) }}">
                            <select name="status" onchange="this.form.submit()">
                                <option value="Pending" {{ $task->status === 'Pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="Completed" {{ $task->status === 'Completed' ? 'selected' : '' }}>
                                    Completed
                                </option>
                            </select>
                        </div>
                    </form>
                </td>

                <!-- Delete -->
                <td>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                        @csrf
                        @method('DELETE')
                        <button class="danger">✕</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center;">No tasks yet</td>
            </tr>
        @endforelse

        </tbody>
    </table>
</div>

</body>
</html>
