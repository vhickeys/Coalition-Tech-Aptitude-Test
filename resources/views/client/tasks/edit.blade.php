@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')

    <div class="container">

        <div class="row mb-4">
            <div class="col-12">
                <h3>Edit Task</h3>
            </div>
        </div>

        <x-alert />

        <form method="POST" action="{{ route('update.task', $task->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">

                {{-- Task Name --}}
                <div class="col-12 col-md-6">
                    <input type="text" name="name" class="form-control" value="{{ old('name', $task->name) }}" required>
                </div>

                {{-- Project --}}
                <div class="col-12 col-md-6">
                    <select name="project_id" class="form-select" required>

                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" {{ $task->project_id == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-12 d-flex gap-2">

                    <button class="btn btn-primary">
                        Update Task
                    </button>

                    <a href="{{ route('homepage') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </div>
        </form>

    </div>

@endsection
