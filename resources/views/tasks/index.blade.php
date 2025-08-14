@extends('layouts.app')

@section('content')
<div class="container mt-5">
    @if (\Session::has('success'))
        <div class="alert alert-success">
            <p>{!! \Session::get('success') !!}</p>
        </div>
    @elseif (\Session::has('error'))
        <div class="alert alert-danger">
            <p>{{ \Session::get('error') }}</p>
        </div>
    @endif
</div>

<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Tasks</h1>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary bg-blue-500 text-white py-2 px-4 rounded">Create Task</a>
    
    <table class="table-auto w-full mt-4">
        <thead>
            <tr>
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Title</th>
                <th class="px-4 py-2">Completed</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td class="border px-4 py-2">{{ $task->id }}</td>
                    <td class="border px-4 py-2">{{ $task->title }}</td>
                    <td class="border px-4 py-2">{{ $task->is_completed ? 'Yes' : 'No' }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('tasks.show', $task) }}" class="btn btn-info bg-green-500 text-white py-1 px-2 rounded">View</a>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning bg-yellow-500 text-white py-1 px-2 rounded">Edit</a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger bg-red-500 text-white py-1 px-2 rounded">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4 px-4">
        {{ $tasks->links('vendor.pagination.simple-bootstrap-4') }}
    </div> 
</div>
@endsection
