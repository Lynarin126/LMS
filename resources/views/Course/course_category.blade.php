@extends('admin.layouts.master')

@section('title', 'Course Categories')

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <style>
        .custom-input {
            border: 1px solid #ced4da; border-radius: 6px;
            padding: 10px 15px; transition: all .2s; margin-bottom: 15px;
        }
        .custom-input:focus {
            border-color: #4a67ff;
            box-shadow: 0 0 0 .2rem rgba(74,103,255,.25); outline: none;
        }
    </style>
@endpush

@section('content')

    {{-- ✅ Header គ្មាន Button --}}
<section class="content-header mt-3">
    <div class="container-fluid">
        <h1>Course Categories Management</h1>
    </div>
</section>

    {{-- SUCCESS / ERROR --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mx-3">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mx-3">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    {{-- TABLE - Full Width --}}
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Category List</h3>
            <a href="{{ route('course-categories.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Category
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="50">#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th width="100">Status</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $i => $cat)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $cat->name }}</strong></td>
                            <td>{{ Str::limit($cat->description, 80) ?? '-' }}</td>
                            <td>
                                @if($cat->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                {{-- Edit --}}
                                <a href="{{ route('course-categories.edit', $cat->id) }}"
                                   class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                {{-- Delete --}}
                                <form action="{{ route('course-categories.destroy', $cat->id) }}"
                                      method="POST" style="display:inline"
                                      id="deleteForm-{{ $cat->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            class="btn btn-danger btn-sm delete-btn"
                                            data-id="{{ $cat->id }}" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                No categories found.
                                <a href="{{ route('course-categories.create') }}">Add one now</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer text-muted">
            Total: {{ $categories->count() }} categories
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('backend') }}/plugins/sweetalert2/sweetalert2.min.js"></script>
    <script>
        $(function () {
            $('.delete-btn').click(function () {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Delete this category?',
                    text: 'This cannot be undone!',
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