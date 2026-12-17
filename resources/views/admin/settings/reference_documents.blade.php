@extends('admin.includes.layout')

@section('title', 'References')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')

    <main class="app-wrapper">
        <!-- All Companies Section start  -->
        <div class="companies-section my-4">
            <div class="container-fluid">
                <div class="row">
                    <!-- Sidebar -->
                    @include('admin.settings.sidebar')

                    <!-- Main Content -->
                    <div class="col-md-10 p-0">
                        <div class="main-content">
                            <div class="heading-area-sec mb-3 flex-wrap gap-2">
                                <div class="left-part-sec">
                                    <h3 class="mb-1">References <span style="font-size: 24px;">📌</span></h3>
                                    <p class="text-muted mb-0">Manage the reference documents shown on the References page.</p>
                                </div>
                                <div class="right-part-sec mt-1">
                                    <a href="javascript:void(0);" class="btn btn-export" onclick="addReference()">Add Reference</a>
                                </div>
                            </div>

                            <div class="px-4 pb-4">
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <h6 class="mb-0 text-uppercase">References ({{ $totalCounts }})</h6>
                                    </div>

                                    <table class="table w-100 equipment-report-table mb-0" data-page-length="25">
                                        <thead>
                                            <tr>
                                                <th scope="col">Order</th>
                                                <th scope="col">Title</th>
                                                <th scope="col">File</th>
                                                <th scope="col" class="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($referenceDocuments as $referenceDocument)
                                                <tr>
                                                    <td>{{ $referenceDocument->sort_order }}</td>
                                                    <td>{{ $referenceDocument->title }}</td>
                                                    <td><a href="{{ asset('reference-documents/' . $referenceDocument->file_path) }}" target="_blank">{{ $referenceDocument->file_path }}</a></td>
                                                    <td class="text-end text-nowrap">
                                                        <a href="javascript:void(0);"
                                                           class="btn btn-outline-primary btn-sm btn-edit-reference"
                                                           data-id="{{ $referenceDocument->id }}"
                                                           data-title="{{ $referenceDocument->title }}"
                                                           data-file="{{ $referenceDocument->file_path }}"
                                                           data-order="{{ $referenceDocument->sort_order }}">
                                                            Edit
                                                        </a>
                                                        <a href="javascript:void(0);"
                                                           class="btn btn-outline-danger btn-sm btn-delete-reference"
                                                           data-id="{{ $referenceDocument->id }}"
                                                           data-title="{{ $referenceDocument->title }}">
                                                            Delete
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- All Companies Section End  -->
    </main>

    {{-- Add / Edit Reference modal --}}
    <div class="modal fade" id="reference_Modal" tabindex="-1" aria-labelledby="referenceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="referenceModalLabel">New Reference</h1>
                    <div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body ps-0">
                    <form class="company-form" action="" method="post" id="form_Reference" enctype="multipart/form-data">
                        @csrf
                        <div class="row mx-0">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="referenceTitle" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">File <span class="text-danger">*</span></label>
                                    <input type="file" name="file" id="referenceFile" class="form-control" accept=".pdf,.doc,.docx" />
                                    <small class="text-muted" id="referenceFileHint"></small>
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" id="referenceOrder" class="form-control" />
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="btnSaveReference">Save Reference</button>
                </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        let currentFile = '';

        $(document).ready(function() {
            $('.equipment-report-table').each(function() {
                if (!$.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable({
                        "pageLength": $(this).data('page-length') || 10,
                        "ordering": true,
                        "info": true,
                        "searching": true,
                        "dom": '<"d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"l f>r<"table-responsive"t><"d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"i p>'
                    });
                }
            });
        });

        function addReference() {
            currentFile = '';
            $('#referenceModalLabel').text('New Reference');
            $('#referenceFileHint').text('');
            $('#form_Reference').attr('action', "{{ route('admin.settings.reference_document.store') }}");
            $('#reference_Modal').modal('show');
        }

        $(document).on('click', '.btn-edit-reference', function(e) {
            e.preventDefault();
            currentFile = $(this).data('file') || '';

            $('#referenceModalLabel').text('Edit Reference');
            $('#referenceTitle').val($(this).data('title'));
            $('#referenceOrder').val($(this).data('order'));
            $('#referenceFileHint').text('Current file: ' + currentFile + '. Leave empty to keep it.');
            $('#form_Reference').attr('action', "{{ url('admin/settings/reference_document/update') }}/" + $(this).data('id'));
            $('#reference_Modal').modal('show');
        });

        $("#form_Reference").validate({
            ignore: [],
            rules: {
                title: { required: true, maxlength: 255 },
                file: {
                    required: function() { return !currentFile; }
                },
                sort_order: { digits: true }
            },
            messages: {
                title: { required: "Please enter the title.", maxlength: "Title must not exceed 255 characters." },
                file: { required: "Please choose a file." },
                sort_order: { digits: "Display order must be a whole number." }
            },
            errorElement: 'span',
            errorClass: 'invalid-feedback d-block',
            highlight: function(element) { $(element).addClass('is-invalid'); },
            unhighlight: function(element) { $(element).removeClass('is-invalid'); },
            errorPlacement: function(error, element) { error.insertAfter(element); }
        });

        $('#reference_Modal').on('hidden.bs.modal', function () {
            $("#form_Reference").validate().resetForm();
            $('#form_Reference')[0].reset();
            $('#form_Reference .is-invalid').removeClass('is-invalid');
        });

        $('#form_Reference').submit(function(e) {
            e.preventDefault();

            if (!$('#form_Reference').valid()) {
                return;
            }

            const btn = $('#btnSaveReference');
            btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: $(this).attr('action'),
                method: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    toastr.success(response.message);
                    $('#reference_Modal').modal('hide');
                    setTimeout(() => location.reload(), 1000);
                },
                error: function(xhr) {
                    btn.prop('disabled', false).text('Save Reference');
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong while saving the reference.');
                }
            });
        });

        $(document).on('click', '.btn-delete-reference', function(e) {
            e.preventDefault();
            let id = $(this).data('id');

            Swal.fire({
                title: 'Delete reference?',
                text: $(this).data('title'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                confirmButtonColor: '#d33'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                $.ajax({
                    url: "{{ url('admin/settings/reference_document/delete') }}/" + id,
                    method: "POST",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        toastr.success(response.message);
                        setTimeout(() => location.reload(), 1000);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong while deleting the reference.');
                    }
                });
            });
        });
    </script>
@endpush
