@extends('theme::admin.include.admin')

@section('title', 'Blogs')

@push('styles')
    <style>
        .copy-success-message {
            margin-left: 5px;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .copy-link-btn:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }
    </style>
@endpush

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-baseline ">
            <h5 class="card-header">Blogs</h5>

            <div>
                @haveaccess('admin.blogs.create')
                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary me-3"><i class='bx bx-plus'></i> Add
                        Blog</a>
                @endhaveaccess
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table id="blogs-table" class="table ">
                        <thead>
                            <tr class="text-nowrap">
                                <th>Featured Image</th>
                                <th>Title</th>
                                <th>Published</th>
                                <th>Publish Date</th>
                                <th>Create Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#blogs-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.blogs.index') }}",
                columns: [{
                        data: 'featured_image',
                        name: 'featured_image',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'is_published',
                        name: 'is_published',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'publish_date',
                        name: 'publish_date'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ],
                stateSave: true,
                responsive: true,
                dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                pageLength: 10,
                buttons: [{
                        extend: 'copy',
                        className: 'btn btn-sm btn-outline-secondary'
                    },
                    {
                        extend: 'csv',
                        className: 'btn btn-sm btn-outline-primary'
                    },
                    {
                        extend: 'excel',
                        className: 'btn btn-sm btn-outline-success'
                    },
                    {
                        extend: 'pdf',
                        className: 'btn btn-sm btn-outline-danger'
                    },
                    {
                        extend: 'print',
                        className: 'btn btn-sm btn-outline-info'
                    }
                ],
                initComplete: function() {
                    // Delete button event handler
                    $('#blogs-table').on('click', '.delete-btn', function() {
                        const blogId = $(this).data('id');
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "You won't be able to revert this!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, delete it!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $('#delete-form-' + blogId).submit();
                            }
                        });
                    });

                    // Copy URL to clipboard
                    $('#blogs-table').on('click', '.copy-link-btn', function() {
                        const url = $(this).data('url');
                        const $temp = $('<input>');
                        $('body').append($temp);
                        $temp.val(url).select();
                        document.execCommand('copy');
                        $temp.remove();

                        // Show copied message
                        const $successMsg = $(this).next('.copy-success-message');
                        $successMsg.show();
                        setTimeout(() => {
                            $successMsg.hide();
                        }, 2000);
                    });
                }
            });
        });
    </script>
@endpush
