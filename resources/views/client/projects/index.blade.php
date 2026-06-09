@extends('layouts.app')

@section('title', 'Add Project')

@section('content')

    <div class="container">

        {{-- Page Header --}}
        <div class="row align-items-center mb-4">
            <div class="col-12 col-md-6 mb-2 mb-md-0">
                <h2 class="mb-0">Add Project</h2>
            </div>

            <div class="col-12 col-md-6 text-md-end">
                <a href="{{ route('homepage') }}" class="btn btn-secondary">
                    Go Back
                </a>
            </div>
        </div>

        <x-alert />

        {{-- Project Form --}}
        <div class="row justify-content-center mt-4">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form method="POST" action="{{ route('store.project') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">
                                    Project Name
                                </label>

                                <input type="text" name="name" class="form-control" placeholder="Enter project name"
                                    required>
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-success">
                                    Add Project
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
