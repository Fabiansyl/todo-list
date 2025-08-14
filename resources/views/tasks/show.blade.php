
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Task Details</h1>
        <p><strong>ID:</strong> {{ $task->id }}</p>
        <p><strong>Title:</strong> {{ $task->title }}</p>
        <p><strong>Completed:</strong> {{ $task->is_completed ? 'Yes' : 'No' }}</p>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
    </div>
@endsection
