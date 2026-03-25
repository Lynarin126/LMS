@extends('admin.layouts.master')

@section('title', 'Edit Course')

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <style>
        .required { color:red; font-weight:bold; }
        .custom-input {
            border:1px solid #ced4da; border-radius:6px;
            padding:10px 15px; transition:all .2s; margin-bottom:15px;
        }
        .custom-input:focus {
            border-color:#4a67ff;
            box-shadow:0 0 0 .2rem rgba(74,103,255,.25); outline:none;
        }
        .thumbnail-preview {
            width:240px; height:150px; border:2px dashed #ced4da;
            border-radius:8px; background:#f8f9fa; display:flex;
            align-items:center; justify-content:center;
            cursor:pointer; overflow:hidden; transition:all .2s;
        }
        .thumbnail-preview:hover { border-color:#4a67ff; background:#eef1ff; }
        .thumbnail-preview img { width:100%; height:100%; object-fit:cover; }
    </style>
@endpush

@section('content')

    <div class="row mt-4">
        <div class="col-12">
            <h2>Edit Course</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('course.index') }}">Course List</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
            <hr>
        </div>
    </div>

    <div class="card bg-white shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Edit: {{ $course->title }}</h3>
        </div>

        <form action="{{ route('course.update', $course->id) }}"
              method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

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

                <div class="row">

                    {{-- Category --}}
                    <div class="col-md-6">
                        <label>Department <span class="required">*</span></label>
                        <select name="category_id" class="form-control custom-input select2" required>
                            <option value="">-- Select Department --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $course->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Title --}}
                    <div class="col-md-6">
                        <label>Course Title <span class="required">*</span></label>
                        <input type="text" name="title"
                               value="{{ old('title', $course->title) }}"
                               class="form-control custom-input" required>
                    </div>

                    {{-- Code --}}
                    <div class="col-md-6 mt-2">
                        <label>Course Code</label>
                        <input type="text" name="code"
                               value="{{ old('code', $course->code) }}"
                               class="form-control custom-input"
                               placeholder="CS101">
                    </div>

                    {{-- Duration --}}
                    <div class="col-md-6 mt-2">
                        <label>Duration (Hours)</label>
                        <input type="number" name="duration_hours"
                               value="{{ old('duration_hours', $course->duration_hours) }}"
                               class="form-control custom-input">
                    </div>

                    {{-- Fee --}}
                    <div class="col-md-6 mt-2">
                        <label>Course Fee ($)</label>
                        <input type="number" step="0.01" name="fee"
                               value="{{ old('fee', $course->fee) }}"
                               class="form-control custom-input">
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6 mt-2">
                        <label>Status</label>
                        <select name="is_active" class="form-control custom-input">
                            <option value="1" {{ old('is_active', $course->is_active) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', $course->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="col-md-12 mt-2">
                        <label>Description</label>
                        <textarea name="description" class="form-control custom-input" rows="4">{{ old('description', $course->description) }}</textarea>
                    </div>

                    {{-- Start Date --}}
                    <div class="col-md-6 mt-2">
                        <label>Start Date</label>
                        <input type="date" name="start_date"
                               value="{{ old('start_date', $course->start_date) }}"
                               class="form-control custom-input">
                    </div>

                    {{-- End Date --}}
                    <div class="col-md-6 mt-2">
                        <label>End Date</label>
                        <input type="date" name="end_date"
                               value="{{ old('end_date', $course->end_date) }}"
                               class="form-control custom-input">
                    </div>

                    {{-- Thumbnail --}}
                    <div class="col-md-6 mt-3">
                        <label>Course Thumbnail</label>
                        <div class="thumbnail-preview"
                             onclick="document.getElementById('thumbnail').click()">
                            <img id="thumbnailPreview"
                                 src="{{ $course->thumbnail ? asset('storage/'.$course->thumbnail) : '' }}"
                                 {{ $course->thumbnail ? '' : 'style=display:none' }}>
                            <span id="thumbnailText"
                                  {{ $course->thumbnail ? 'style=display:none' : '' }}>
                                <i class="fas fa-image fa-2x"></i><br>
                                Click to change image
                            </span>
                        </div>
                        <input type="file" name="thumbnail" id="thumbnail"
                               class="d-none" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>

                </div>
            </div>

            <div class="card-footer text-right">
                <a href="{{ route('course.index') }}" class="btn btn-secondary px-4">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn btn-warning px-4">
                    <i class="fas fa-save"></i> Update Course
                </button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('backend') }}/plugins/select2/js/select2.full.min.js"></script>
    <script>
        $(function () {
            $('.select2').select2({ theme: 'bootstrap4', width: '100%' });
            $('#thumbnail').on('change', function (e) {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#thumbnailPreview').attr('src', e.target.result).show();
                    $('#thumbnailText').hide();
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
@endpush