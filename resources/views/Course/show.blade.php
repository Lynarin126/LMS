@extends('admin.layouts.master')

@section('title', 'Course Detail')

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/fontawesome-free/css/all.min.css">
    <style>
        .info-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 13px;
            text-transform: uppercase;
        }
        .info-value {
            font-size: 15px;
            color: #2d3748;
        }
        .course-thumbnail {
            width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }
        .badge-active {
            background: #d4edda; color: #155724;
            padding: 5px 12px; border-radius: 20px; font-size: 13px;
        }
        .badge-inactive {
            background: #f8d7da; color: #721c24;
            padding: 5px 12px; border-radius: 20px; font-size: 13px;
        }
    </style>
@endpush

@section('content')

    {{-- BREADCRUMB --}}
    <div class="row mt-4">
        <div class="col-12">
            <h2>Course Detail</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('course.index') }}">Course List</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $course->title }}</li>
                </ol>
            </nav>
            <hr>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="row">

        {{-- LEFT: Thumbnail + Actions --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">

                    {{-- Thumbnail --}}
                    @if($course->thumbnail)
                        <img src="{{ asset('storage/'.$course->thumbnail) }}"
                             alt="{{ $course->title }}" class="course-thumbnail mb-3">
                    @else
                        <img src="https://via.placeholder.com/400x250?text=No+Image"
                             alt="No Image" class="course-thumbnail mb-3">
                    @endif

                    {{-- Status Badge --}}
                    <div class="mb-3">
                        @if($course->is_active)
                            <span class="badge-active">
                                <i class="fas fa-check-circle"></i> Active
                            </span>
                        @else
                            <span class="badge-inactive">
                                <i class="fas fa-times-circle"></i> Inactive
                            </span>
                        @endif
                    </div>

                    {{-- Action Buttons --}}
                    <a href="{{ route('course.edit', $course->id) }}"
                       class="btn btn-warning btn-block mb-2">
                        <i class="fas fa-edit"></i> Edit Course
                    </a>

                    <form action="{{ route('course.destroy', $course->id) }}"
                          method="POST" id="deleteCourseForm">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-danger btn-block"
                                id="deleteCourseBtn">
                            <i class="fas fa-trash"></i> Delete Course
                        </button>
                    </form>

                    <a href="{{ route('course.index') }}"
                       class="btn btn-secondary btn-block mt-2">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>

                </div>
            </div>
        </div>

        {{-- RIGHT: Course Info --}}
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book"></i> {{ $course->title }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">

                        {{-- Course Code --}}
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Course Code</div>
                            <div class="info-value">
                                {{ $course->code ?? '-' }}
                            </div>
                        </div>

                        {{-- Department --}}
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Department</div>
                            <div class="info-value">
                                {{ $course->category?->name ?? 'N/A' }}
                            </div>
                        </div>

                        {{-- Duration --}}
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Duration</div>
                            <div class="info-value">
                                {{ $course->duration_hours ? $course->duration_hours.' Hours' : '-' }}
                            </div>
                        </div>

                        {{-- Fee --}}
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Course Fee</div>
                            <div class="info-value">
                                ${{ number_format($course->fee, 2) }}
                            </div>
                        </div>

                        {{-- Start Date --}}
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Start Date</div>
                            <div class="info-value">
                                {{ $course->start_date ? \Carbon\Carbon::parse($course->start_date)->format('d M Y') : '-' }}
                            </div>
                        </div>

                        {{-- End Date --}}
                        <div class="col-md-6 mb-3">
                            <div class="info-label">End Date</div>
                            <div class="info-value">
                                {{ $course->end_date ? \Carbon\Carbon::parse($course->end_date)->format('d M Y') : '-' }}
                            </div>
                        </div>

                        {{-- Created At --}}
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Created At</div>
                            <div class="info-value">
                                {{ $course->created_at?->format('d M Y') }}
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="col-md-12 mb-3">
                            <div class="info-label">Description</div>
                            <div class="info-value">
                                {{ $course->description ?? '-' }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Lessons ក្នុង Course នេះ --}}
            <div class="card shadow-sm mt-3">
                <div class="card-header d-flex justify-content-between">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i> Lessons in this Course
                    </h3>
                    <a href="{{ route('lessons.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Lesson
                    </a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Lesson Title</th>
                                <th>Type</th>
                                <th>Order</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($course->lessons ?? [] as $i => $lesson)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $lesson->lesson_title }}</td>
                                    <td>
                                        @if($lesson->content_type == 'text')
                                            <span class="badge badge-info">Text</span>
                                        @elseif($lesson->content_type == 'video')
                                            <span class="badge badge-warning">Video</span>
                                        @else
                                            <span class="badge badge-dark">File</span>
                                        @endif
                                    </td>
                                    <td>{{ $lesson->lesson_order ?? '-' }}</td>
                                    <td>
                                        @if($lesson->status == 'active')
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-secondary">{{ $lesson->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No lessons yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('backend') }}/plugins/sweetalert2/sweetalert2.min.js"></script>
    <script>
        $(function () {
            $('#deleteCourseBtn').click(function () {
                Swal.fire({
                    title: 'Delete this course?',
                    text: 'This cannot be undone!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#deleteCourseForm').submit();
                    }
                });
            });
        });
    </script>
@endpush