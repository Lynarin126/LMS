@extends('admin.layouts.master')

@section('title', 'Subjects Management')

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ asset('backend') }}/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
@endpush

@section('content')

    <section class="content-header mt-3">
        <div class="container-fluid">
            <h1>Subjects Management</h1>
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

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Subject List</h3>
            <a href="{{ route('subject.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Subject
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped data-table">
                <thead class="table-dark">
                    <tr>
                        <th width="50">#</th>
                        <th>Subject Name</th>
                        <th>Code</th>
                        <th>Course</th>
                        <th width="80">Credit</th>
                        <th width="100">Status</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $i => $subject)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $subject->name }}</strong></td>
                            <td>{{ $subject->code ?? '-' }}</td>
                            <td>{{ $subject->course?->title ?? 'N/A' }}</td>
                            <td>{{ $subject->credit ?? '-' }}</td>
                            <td>
                                @if($subject->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                {{-- Edit --}}
                                <a href="{{ route('subject.edit', $subject->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                {{-- Delete --}}
                                <form action="{{ route('subject.destroy', $subject->id) }}"
                                      method="POST" style="display:inline"
                                      id="deleteForm-{{ $subject->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            class="btn btn-danger btn-sm delete-btn"
                                            data-id="{{ $subject->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                No subjects found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer text-muted">
            Total: {{ $subjects->count() }} subjects
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('backend') }}/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('backend') }}/plugins/sweetalert2/sweetalert2.min.js"></script>
    <script>
        $(function () {
            $('.data-table').DataTable({
                pageLength: 10,
                responsive: true
            });

            $('.delete-btn').click(function () {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Delete this subject?',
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