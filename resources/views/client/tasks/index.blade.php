@extends('layouts.app')

@section('title', 'Homepage')

@section('content')

    <div class="container">

        <div class="row align-items-center mb-5">

            {{-- Title --}}
            <div class="col-12 col-md-7 mb-2 mb-md-0">
                <h2 class="mb-0">Task Manager</h2>
            </div>

            {{-- Content --}}
            <div class="col-12 col-md-5">
                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-md-end">

                    {{-- Project Filter --}}
                    <form method="GET" action="{{ route('homepage') }}" class="w-100 w-sm-auto m-0">
                        <select name="project" class="form-select form-select-sm" onchange="this.form.submit()">

                            <option value="">All Projects</option>

                            @forelse ($projects as $project)
                                <option value="{{ $project->id }}" {{ request('project') == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @empty
                                <option>
                                    No project found
                                </option>
                            @endforelse

                        </select>
                    </form>

                    {{-- Button --}}
                    <a href="{{ route('create.project') }}" class="btn btn-dark btn-sm w-100 w-sm-auto text-center">
                        Create Project
                    </a>

                </div>
            </div>

        </div>

        <x-alert />

        {{-- My Custom Made Delete Confirmation Modal --}}
        <form action="{{ route('delete.task') }}" method="post">
            @csrf
            <div class="modal fade" id="deleteTaskModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="staticBackdropLabel">Delete this Task?</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete this task?
                            <input type="hidden" id="taskId" name="taskId">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-danger">Yes Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        {{-- Create Task Section --}}

        <div class="row my-5">
            <div class="col-12">

                <form method="POST" action="{{ route('store.task') }}">
                    @csrf

                    <div class="row g-2 align-items-end">

                        {{-- Task Name --}}
                        <div class="col-12 col-md-6">
                            <input type="text" name="name" placeholder="Task name" class="form-control">
                        </div>

                        {{-- Project Select --}}
                        <div class="col-12 col-md-3">
                            <select name="project_id" class="form-select">

                                <option value="">Select Project</option>

                                @forelse ($projects as $project)
                                    <option value="{{ $project->id }}">
                                        {{ $project->name }}
                                    </option>
                                @empty
                                    <option>
                                        No project found
                                    </option>
                                @endforelse

                            </select>
                        </div>

                        {{-- Button --}}
                        <div class="col-12 col-md-3 d-grid">

                            <button class="btn btn-success">
                                Add Task
                            </button>

                        </div>

                    </div>
                </form>

            </div>
        </div>

        {{-- View Tasks Section --}}
        <div class="table-responsive">

            <table class="table table-bordered align-middle" id="task-table">

                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">S/N</th>
                        <th>Task</th>
                        <th>Project</th>
                        <th style="width: 160px;">Actions</th>
                    </tr>
                </thead>

                <tbody id="sortable">

                    @forelse ($tasks as $task)
                        <tr data-id="{{ $task->id }}">

                            {{-- Serial Number --}}
                            <td class="text-muted">
                                {{ $loop->iteration }}
                            </td>

                            {{-- Task Name --}}
                            <td class="fw-semibold">
                                {{ $task->name }}
                            </td>

                            {{-- Project --}}
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $task->project->name }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="d-flex gap-1">

                                    {{-- Edit button --}}
                                    <a href="{{ route('edit.task', ['task' => $task->id]) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    {{-- Delete button --}}
                                    <a href="javascript:void(0)" class="btn btn-danger btn-sm"
                                        onclick="openDeleteModal(event, {{ $task->id }}, '#deleteTaskModal', '#taskId')">
                                        Delete
                                    </a>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <div class="py-3">
                                    <h6 class="mb-1">No tasks found</h6>
                                    <small>Create your first task to get started</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        let el = document.getElementById('sortable');

        new Sortable(el, {
            animation: 150,
            onEnd: function () {
                let order = [];

                document.querySelectorAll('#sortable tr').forEach((row) => {
                    order.push(row.dataset.id);
                });

                fetch("{{ route('reorder.tasks') }}", {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        order
                    })
                });
            }
        });

        function openDeleteModal(event, itemId, modalId, inputId) {
            event.preventDefault();
            document.querySelector(inputId).value = itemId;
            let modal = new bootstrap.Modal(document.querySelector(modalId));
            modal.show();
        }
    </script>
@endpush