@extends('admin.layouts.master')

@section('title', 'Edit Lesson Content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <style>
        .required { color:red; font-weight:bold; }
        .custom-input {
            border:1px solid #ced4da; border-radius:6px; padding:10px 15px;
            transition:all .2s; margin-bottom:15px;
        }
        .custom-input:focus {
            border-color:#4a67ff; box-shadow:0 0 0 .2rem rgba(74,103,255,.25); outline:none;
        }
        .thumbnail-preview {
            width:240px; height:150px; border:2px dashed #ced4da; border-radius:8px;
            background:#f8f9fa; display:flex; align-items:center; justify-content:center;
            cursor:pointer; overflow:hidden; transition:all .2s;
        }
        .thumbnail-preview:hover { border-color:#4a67ff; background:#eef1ff; }
        .thumbnail-preview img { width:100%; height:100%; object-fit:cover; }
        .thumbnail-preview span { color:#6c757d; text-align:center; font-size:14px; }
    </style>
@endpush

@section('content')

    {{-- BREADCRUMB --}}
    <div class="row mt-4">
        <div class="col-12">
            <h2>Edit Lesson Content</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('lessons.index') }}">Lesson Contents</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
            <hr>
        </div>
    </div>

    {{-- FORM --}}
    <div class="card bg-white shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Edit: {{ $lessonContent->lesson_title }}</h3>
        </div>

        <form action="{{ route('lessons.update', $lessonContent->id) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">

                {{-- Validation Errors --}}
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
                    <div class="col-md-6">
                        <label>Course <span class="required">*</span></label>
                        <select name="course_id" class="form-control custom-input select2" required>
                            <option value="">-- Choose Course --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ $lessonContent->course_id == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lesson Title --}}
                    <div class="col-md-6">
                        <label>Lesson Title <span class="required">*</span></label>
                        <input type="text" name="lesson_title"
                               value="{{ old('lesson_title', $lessonContent->lesson_title) }}"
                               class="form-control custom-input @error('lesson_title') is-invalid @enderror"
                               required>
                        @error('lesson_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Unit Title --}}
                    <div class="col-md-6 mt-2">
                        <label>Unit Title</label>
                        <input type="text" name="unit_title"
                               value="{{ old('unit_title', $lessonContent->unit_title) }}"
                               class="form-control custom-input"
                               placeholder="Unit 1: Introduction">
                    </div>

                    {{-- Unit Order --}}
                    <div class="col-md-6 mt-2">
                        <label>Unit Order</label>
                        <input type="number" name="unit_order"
                               value="{{ old('unit_order', $lessonContent->unit_order) }}"
                               class="form-control custom-input"
                               placeholder="1">
                    </div>

                    {{-- Content Type --}}
                    <div class="col-md-6 mt-2">
                        <label>Content Type <span class="required">*</span></label>
                        <select name="content_type" id="content_type"
                                class="form-control custom-input select2" required>
                            <option value="">-- Choose Type --</option>
                            <option value="text"  {{ old('content_type', $lessonContent->content_type) == 'text'  ? 'selected' : '' }}>Text / Article</option>
                            <option value="video" {{ old('content_type', $lessonContent->content_type) == 'video' ? 'selected' : '' }}>Video URL</option>
                            <option value="file"  {{ old('content_type', $lessonContent->content_type) == 'file'  ? 'selected' : '' }}>Upload File</option>
                        </select>
                    </div>

                    {{-- Lesson Order --}}
                    <div class="col-md-6 mt-2">
                        <label>Lesson Order</label>
                        <input type="number" name="lesson_order"
                               value="{{ old('lesson_order', $lessonContent->lesson_order) }}"
                               class="form-control custom-input"
                               placeholder="1">
                    </div>

                    {{-- Description --}}
                    <div class="col-md-12 mt-2">
                        <label>Description</label>
                        <textarea name="description" class="form-control custom-input" rows="3">{{ old('description', $lessonContent->description) }}</textarea>
                    </div>

                    {{-- Text Content --}}
                    <div class="col-md-12 mt-2" id="text_content_wrap" style="display:none;">
                        <label>Text Content</label>
                        <textarea name="text_content" class="form-control custom-input" rows="6">{{ old('text_content', $lessonContent->text_content) }}</textarea>
                        @error('text_content')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Video URL --}}
                    <div class="col-md-12 mt-2" id="video_url_wrap" style="display:none;">
                        <label>Video URL</label>
                        <input type="url" name="video_url"
                               value="{{ old('video_url', $lessonContent->video_url) }}"
                               class="form-control custom-input"
                               placeholder="https://youtube.com/...">
                        @error('video_url')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Upload File --}}
                    <div class="col-md-12 mt-2" id="file_upload_wrap" style="display:none;">
                        <label>Upload File</label>

                        {{-- បង្ហាញ File ចាស់ --}}
                        @if($lessonContent->content_file_path)
                            <div class="mb-2 p-2 bg-light rounded">
                                <i class="fas fa-file text-primary"></i>
                                <strong>Current File:</strong> {{ $lessonContent->content_file_name }}
                                <small class="text-muted">(Upload new file to replace)</small>
                            </div>
                        @endif

                        <input type="file" name="content_file" class="form-control custom-input"
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.mp4,.mov,.avi,.mkv">
                        @error('content_file')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Thumbnail --}}
                    <div class="col-md-6 mt-3">
                        <label>Thumbnail</label>
                        <div class="thumbnail-preview" onclick="document.getElementById('thumbnail').click()">
                            <span id="thumbnailText" {{ $lessonContent->thumbnail_path ? 'style=display:none' : '' }}>
                                <i class="fas fa-image fa-2x"></i><br>Click to upload image
                            </span>
                            <img id="thumbnailPreview"
                                 src="{{ $lessonContent->thumbnail_path ? asset('storage/'.$lessonContent->thumbnail_path) : '' }}"
                                 {{ $lessonContent->thumbnail_path ? '' : 'style=display:none' }}>
                        </div>
                        <input type="file" name="thumbnail" id="thumbnail" class="d-none" accept="image/*">
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6 mt-3">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control custom-input select2" required>
                            <option value="active"   {{ old('status', $lessonContent->status) == 'active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $lessonContent->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="draft"    {{ old('status', $lessonContent->status) == 'draft'    ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                </div>
            </div>

            {{-- Footer Buttons --}}
            <div class="card-footer text-right">
                <a href="{{ route('lessons.index') }}" class="btn btn-secondary px-4">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn btn-warning px-4">
                    <i class="fas fa-save"></i> Update Lesson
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

            // Thumbnail Preview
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

            // Toggle Content Fields
            function toggleContentFields() {
                const type = $('#content_type').val();
                $('#text_content_wrap, #video_url_wrap, #file_upload_wrap').hide();
                if (type === 'text')  $('#text_content_wrap').show();
                if (type === 'video') $('#video_url_wrap').show();
                if (type === 'file')  $('#file_upload_wrap').show();
            }

            $('#content_type').on('change', toggleContentFields);
            toggleContentFields(); // ← Run ភ្លាមដើម្បីបង្ហាញ Field ត្រឹមត្រូវ
        });
    </script>
@endpush

