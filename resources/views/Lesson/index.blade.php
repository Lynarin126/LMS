@extends('admin.layouts.master')

@section('title', 'Lesson Contents Management')

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

    <style>
        .custom-input {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            padding: 0.5rem 1rem;
            box-shadow: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            margin-bottom: 15px;
        }
        .custom-input:focus {
            border-color: #4a67ff;
            box-shadow: 0 0 0 0.2rem rgba(74, 103, 255, 0.25);
            outline: none;
        }
        .thumb {
            width: 55px;
            height: 38px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }
    </style>
@endpush

@section('content')

    {{-- PAGE HEADER --}}
    <section class="content-header">
        <div class="container-fluid">
            <h1>Lesson Contents Management</h1>
        </div>
    </section>

    {{-- SUCCESS / ERROR MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mx-3">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mx-3">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- FILTERS --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Filters</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('lessons.index') }}">
                <div class="row">

                    {{-- Filter Course --}}
                    <div class="col-md-3">
                        <label class="mb-1">Course</label>
                        <select name="course_id" class="form-control select2 custom-input">
                            <option value="">All Courses</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}"
                                    {{ request('course_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Content Type --}}
                    <div class="col-md-3">
                        <label class="mb-1">Content Type</label>
                        <select name="content_type" class="form-control select2 custom-input">
                            <option value="">All Types</option>
                            <option value="text"  {{ request('content_type') == 'text'  ? 'selected' : '' }}>Text</option>
                            <option value="video" {{ request('content_type') == 'video' ? 'selected' : '' }}>Video</option>
                            <option value="file"  {{ request('content_type') == 'file'  ? 'selected' : '' }}>File</option>
                        </select>
                    </div>

                    {{-- Filter Status --}}
                    <div class="col-md-2">
                        <label class="mb-1">Status</label>
                        <select name="status" class="form-control select2 custom-input">
                            <option value="">All Status</option>
                            <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="draft"    {{ request('status') == 'draft'    ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    {{-- Filter Keyword --}}
                    <div class="col-md-2">
                        <label class="mb-1">Keyword</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control custom-input" placeholder="Search title...">
                    </div>

                    {{-- Buttons --}}
                    <div class="col-md-2 d-flex align-items-center mt-2">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="{{ route('lessons.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Lesson Content List</h3>
            <a href="{{ route('lessons.create') }}" class="btn btn-primary btn-sm float-right">
                <i class="fas fa-plus"></i> Add
            </a>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped data-table">
                <thead>
                    <tr>
                        <th width="40">#</th>
                        <th width="80">Thumb</th>
                        <th>Lesson Title</th>
                        <th>Course</th>
                        <th width="90">Type</th>
                        <th width="90">Order</th>
                        <th width="120">Status</th>
                        <th width="170">Created</th>
                        <th width="200">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lessons as $i => $l)
                        <tr>
                            <td>{{ $i + 1 }}</td>

                            {{-- Thumbnail --}}
                            <td>
                                @if($l->thumbnail_path)
                                    <img class="thumb" src="{{ asset('storage/' . $l->thumbnail_path) }}" alt="thumb">
                                @else
                                    <img class="thumb" src="https://via.placeholder.com/120x80.png?text=No+Img" alt="thumb">
                                @endif
                            </td>

                            <td>{{ $l->lesson_title }}</td>
                            <td>{{ $l->course?->title ?? 'N/A' }}</td>

                            {{-- Type Badge --}}
                            <td>
                                @if($l->content_type == 'text')
                                    <span class="badge badge-info">Text</span>
                                @elseif($l->content_type == 'video')
                                    <span class="badge badge-warning">Video</span>
                                @else
                                    <span class="badge badge-dark">File</span>
                                @endif
                            </td>

                            <td>{{ $l->lesson_order ?? '-' }}</td>

                            {{-- Status Badge --}}
                            <td>
                                @if($l->status == 'active')
                                    <span class="badge badge-success">Active</span>
                                @elseif($l->status == 'inactive')
                                    <span class="badge badge-danger">Inactive</span>
                                @else
                                    <span class="badge badge-secondary">Draft</span>
                                @endif
                            </td>

                            <td>{{ $l->created_at?->format('Y-m-d') }}</td>

                            {{-- Actions --}}
                            <td>
                                {{-- View --}}
                                <a href="{{ route('lessons.show', $l->id) }}"
                                   class="btn btn-secondary btn-sm" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                {{-- Edit --}}
                                <a href="{{ route('lessons.edit', $l->id) }}"
                                   class="btn btn-info btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- Open / Download (File only) --}}
                                @if($l->content_type == 'file' && $l->content_file_path)
                                    <a target="_blank"
                                       href="{{ route('lessons.lesson-contents.open', $l->id) }}"
                                       class="btn btn-success btn-sm" title="Open File">
                                        <i class="fas fa-file"></i>
                                    </a>
                                    <a href="{{ route('lessons.lesson-contents.download', $l->id) }}"
                                       class="btn btn-primary btn-sm" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @endif

                                {{-- ✅ Delete --}}
                                <form action="{{ route('lessons.destroy', $l->id) }}"
                                      method="POST" style="display:inline"
                                      id="deleteForm-{{ $l->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            class="btn btn-danger btn-sm delete-btn"
                                            data-id="{{ $l->id }}"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                No lesson contents found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('backend') }}/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/select2/js/select2.full.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/sweetalert2/sweetalert2.min.js"></script>

    <script>
        $(function () {

            // DataTable
            $('.data-table').DataTable({
                pageLength: 10,
                responsive: true
            });

            // Select2
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%'
            });

            // ✅ Delete with SweetAlert
            $('.delete-btn').click(function () {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Delete this lesson?',
                    text: 'This action cannot be undone!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#deleteForm-' + id).submit();
                    }
                });
            });

        });
    </script>
@endpush