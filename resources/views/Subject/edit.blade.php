@extends('admin.layouts.master')

@section('title', 'Edit Subject')

@push('styles')
<link rel="stylesheet" href="{{ asset('backend') }}/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="{{ asset('backend') }}/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

<style>
    .card {
        border-radius: 12px;
        border: none;
    }

    .card-header {
        background: linear-gradient(45deg, #4a67ff, #6a82fb);
        color: #fff;
        border-radius: 12px 12px 0 0;
    }

    .required {
        color: red;
    }

    label {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px 14px;
        transition: 0.2s;
    }

    .form-control:focus {
        border-color: #4a67ff;
        box-shadow: 0 0 0 0.2rem rgba(74,103,255,.2);
    }

    .btn-primary {
        background: linear-gradient(45deg, #4a67ff, #6a82fb);
        border: none;
    }

    .btn-primary:hover {
        opacity: 0.9;
    }

    .section-title {
        font-size: 14px;
        font-weight: bold;
        color: #999;
        margin-bottom: 10px;
        text-transform: uppercase;
    }
</style>
@endpush

@section('content')

<div class="container mt-4">

    {{-- Header --}}
    <div class="mb-3">
        <h3 class="font-weight-bold">✏️ Edit Subject</h3>
        <small class="text-muted">Update subject information easily</small>
    </div>

    {{-- Card --}}
    <div class="card shadow">

        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Edit: {{ $subject->name }}</span>
            <a href="{{ route('subject.index') }}" class="btn btn-light btn-sm">
                ← Back
            </a>
        </div>

        <form action="{{ route('subject.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">

                {{-- Error --}}
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="row">

                    {{-- Course --}}
                    <div class="col-md-6 mb-3">
                        <label>Course <span class="required">*</span></label>
                        <select name="course_id" class="form-control select2" required>
                            <option value="">-- Select Course --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ old('course_id', $subject->course_id) == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Name --}}
                    <div class="col-md-6 mb-3">
                        <label>Subject Name <span class="required">*</span></label>
                        <input type="text" name="name"
                               value="{{ old('name', $subject->name) }}"
                               class="form-control" required>
                    </div>

                    {{-- Code --}}
                    <div class="col-md-6 mb-3">
                        <label>Subject Code</label>
                        <input type="text" name="code"
                               value="{{ old('code', $subject->code) }}"
                               class="form-control"
                               placeholder="CS101">
                    </div>

                    {{-- Credit --}}
                    <div class="col-md-6 mb-3">
                        <label>Credit</label>
                        <input type="number" step="0.5" name="credit"
                               value="{{ old('credit', $subject->credit) }}"
                               class="form-control"
                               placeholder="3">
                    </div>

                    {{-- Description --}}
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3">
                            {{ old('description', $subject->description) }}
                        </textarea>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6 mb-3">
                        <label>Status <span class="required">*</span></label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ old('is_active', $subject->is_active) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', $subject->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

            </div>

            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('subject.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    💾 Update Subject
                </button>
            </div>

        </form>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('backend') }}/plugins/select2/js/select2.full.min.js"></script>
<script>
    $(function () {
        $('.select2').select2({
            theme: 'bootstrap4',
            width: '100%'
        });
    });
</script>
@endpush