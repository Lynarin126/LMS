@extends('admin.layouts.master')

@section('title', 'Create Course Category')

@push('styles')
    <style>
        .required { color: red; font-weight: bold; }
        .custom-input {
            border: 1px solid #ced4da; border-radius: 6px;
            padding: 10px 15px; transition: all 0.2s; margin-bottom: 15px;
        }
        .custom-input:focus {
            border-color: #4a67ff;
            box-shadow: 0 0 0 0.2rem rgba(74,103,255,.25); outline: none;
        }
    </style>
@endpush

@section('content')

    <div class="row mt-4">
        <div class="col-12">
            <h2>Create Course Category</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('course-categories.index') }}">Category List</a>
                    </li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </nav>
            <hr>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between">
            <h3 class="card-title mb-0">Category Information</h3>
            <a href="{{ route('course-categories.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <form action="{{ route('course-categories.store') }}" method="POST">
            @csrf
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Name --}}
                <div class="form-group">
                    <label>Department Name <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control custom-input"
                           placeholder="e.g. IT Department" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control custom-input"
                              rows="3" placeholder="Optional...">{{ old('description') }}</textarea>
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label>Status <span class="required">*</span></label>
                    <select name="is_active" class="form-control custom-input">
                        <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

            </div>
            <div class="card-footer text-right">
                <a href="{{ route('course-categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Category
                </button>
            </div>
        </form>
    </div>

@endsection