@extends('admin.includes.layout')

@section('title', 'Resource Library')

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
                                    <h3 class="mb-1">Resource Library <span style="font-size: 24px;">📌</span></h3>
                                    <p class="text-muted mb-0">Manage the SOPs and documents shown on the Resource Library page.</p>
                                </div>
                                <div class="right-part-sec mt-1 d-flex flex-wrap gap-2">
                                    <a href="javascript:void(0);" class="btn btn-export" onclick="addSopSection()">Add Section</a>
                                    <a href="javascript:void(0);" class="btn btn-export" onclick="addSopDocument()">Add Document</a>
                                </div>
                            </div>

                            <div class="px-4 pb-4">
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <h6 class="mb-0 text-uppercase">Sections ({{ $sections->count() }})</h6>
                                    </div>

                                    <table class="table w-100 equipment-report-table mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">Order</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Documents</th>
                                                <th scope="col" class="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($sections as $section)
                                                <tr>
                                                    <td>{{ $section->sort_order }}</td>
                                                    <td>{{ $section->name }}</td>
                                                    <td>{{ $section->documents_count }}</td>
                                                    <td class="text-end text-nowrap">
                                                        <a href="javascript:void(0);"
                                                           class="btn btn-outline-primary btn-sm btn-edit-section"
                                                           data-id="{{ $section->id }}"
                                                           data-name="{{ $section->name }}"
                                                           data-order="{{ $section->sort_order }}">
                                                            Edit
                                                        </a>
                                                        <a href="javascript:void(0);"
                                                           class="btn btn-outline-danger btn-sm btn-delete-section"
                                                           data-id="{{ $section->id }}"
                                                           data-name="{{ $section->name }}">
                                                            Delete
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <h6 class="mb-0 text-uppercase">Documents ({{ $totalCounts }})</h6>
                                    </div>

                                    <table class="table w-100 equipment-report-table mb-0" data-page-length="25">
                                        <thead>
                                            <tr>
                                                <th scope="col">Section</th>
                                                <th scope="col">SOP Number</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Revision #</th>
                                                <th scope="col">Revision Date</th>
                                                <th scope="col">Order</th>
                                                <th scope="col">File</th>
                                                <th scope="col" class="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($sopDocuments as $sopDocument)
                                                <tr>
                                                    <td>{{ $sopDocument->section->name }}</td>
                                                    <td>{{ $sopDocument->sop_number }}</td>
                                                    <td>{{ $sopDocument->name }}</td>
                                                    <td>{{ $sopDocument->revision }}</td>
                                                    <td>{{ $sopDocument->revision_date }}</td>
                                                    <td>{{ $sopDocument->sort_order }}</td>
                                                    <td><a href="{{ asset('sop-documents/' . $sopDocument->file_path) }}" target="_blank">View</a></td>
                                                    <td class="text-end text-nowrap">
                                                        <a href="javascript:void(0);"
                                                           class="btn btn-outline-primary btn-sm btn-edit-sop"
                                                           data-id="{{ $sopDocument->id }}"
                                                           data-section="{{ $sopDocument->sop_section_id }}"
                                                           data-number="{{ $sopDocument->sop_number }}"
                                                           data-name="{{ $sopDocument->name }}"
                                                           data-revision="{{ $sopDocument->revision }}"
                                                           data-date="{{ $sopDocument->revision_date }}"
                                                           data-order="{{ $sopDocument->sort_order }}"
                                                           data-file="{{ $sopDocument->file_path }}">
                                                            Edit
                                                        </a>
                                                        <a href="javascript:void(0);"
                                                           class="btn btn-outline-danger btn-sm btn-delete-sop"
                                                           data-id="{{ $sopDocument->id }}"
                                                           data-name="{{ $sopDocument->name }}">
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

    {{-- Add Document modal --}}
    <div class="modal fade" id="add_Sop" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="exampleModalLabel">New Document</h1>
                    <div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body ps-0">
                    <form class="company-form" action="{{ route('admin.settings.sop_document.store') }}" method="post" id="store_Sop" enctype="multipart/form-data">
                        @csrf
                        <div class="row mx-0">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-label">Section <span class="text-danger">*</span></label>
                                    <select name="sop_section_id" class="form-select">
                                        <option value="">Select section</option>
                                        @foreach ($sections as $section)
                                            <option value="{{ $section->id }}">{{ $section->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">SOP Number</label>
                                    <input type="text" placeholder="e.g. SOP-001" name="sop_number" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Revision #</label>
                                    <input type="text" name="revision" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Revision Date</label>
                                    <input type="text" placeholder="e.g. 01/30/2025" name="revision_date" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">File <span class="text-danger">*</span></label>
                                    <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" />
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="AddSop">New Document</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Document modal --}}
    <div class="modal fade" id="edit_Sop" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="editModalLabel">Edit Document</h1>
                    <div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body ps-0">
                    <form class="company-form" action="" method="post" id="update_Sop" enctype="multipart/form-data">
                        @csrf
                        <div class="row mx-0">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-label">Section <span class="text-danger">*</span></label>
                                    <select name="sop_section_id" id="editSopSection" class="form-select">
                                        <option value="">Select section</option>
                                        @foreach ($sections as $section)
                                            <option value="{{ $section->id }}">{{ $section->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">SOP Number</label>
                                    <input type="text" name="sop_number" id="editSopNumber" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="editSopName" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Revision #</label>
                                    <input type="text" name="revision" id="editSopRevision" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Revision Date</label>
                                    <input type="text" name="revision_date" id="editSopDate" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" id="editSopOrder" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Replace File</label>
                                    <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" />
                                    <small class="text-muted">Current file: <a href="#" target="_blank" id="editSopFile"></a>. Leave empty to keep it.</small>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="btnUpdateSop">Save Changes</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Section modal --}}
    <div class="modal fade" id="section_Sop" tabindex="-1" aria-labelledby="sectionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="sectionModalLabel">New Section</h1>
                    <div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body ps-0">
                    <form class="company-form" action="" method="post" id="form_Section">
                        @csrf
                        <div class="row mx-0">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" placeholder="e.g. General SOPs" name="name" id="sectionName" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" id="sectionOrder" class="form-control" />
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="btnSaveSection">Save Section</button>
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

        function addSopDocument() {
            $('#add_Sop').modal('show');
        }

        const sopValidation = {
            ignore: [],
            errorElement: 'span',
            errorClass: 'invalid-feedback d-block',
            highlight: function(element) { $(element).addClass('is-invalid'); },
            unhighlight: function(element) { $(element).removeClass('is-invalid'); },
            errorPlacement: function(error, element) { error.insertAfter(element); }
        };

        $("#store_Sop").validate({
            ...sopValidation,
            rules: {
                sop_section_id: { required: true },
                sop_number: { maxlength: 50 },
                name: { required: true, maxlength: 255 },
                revision: { maxlength: 50 },
                revision_date: { maxlength: 50 },
                sort_order: { digits: true },
                file: { required: true }
            },
            messages: {
                sop_section_id: { required: "Please select a section." },
                sop_number: { maxlength: "SOP number must not exceed 50 characters." },
                name: { required: "Please enter the document name.", maxlength: "Document name must not exceed 255 characters." },
                revision: { maxlength: "Revision must not exceed 50 characters." },
                revision_date: { maxlength: "Revision date must not exceed 50 characters." },
                sort_order: { digits: "Display order must be a whole number." },
                file: { required: "Please choose a file." }
            }
        });

        $("#update_Sop").validate({
            ...sopValidation,
            rules: {
                sop_section_id: { required: true },
                sop_number: { maxlength: 50 },
                name: { required: true, maxlength: 255 },
                revision: { maxlength: 50 },
                revision_date: { maxlength: 50 },
                sort_order: { digits: true }
            },
            messages: {
                sop_section_id: { required: "Please select a section." },
                sop_number: { maxlength: "SOP number must not exceed 50 characters." },
                name: { required: "Please enter the document name.", maxlength: "Document name must not exceed 255 characters." },
                revision: { maxlength: "Revision must not exceed 50 characters." },
                revision_date: { maxlength: "Revision date must not exceed 50 characters." },
                sort_order: { digits: "Display order must be a whole number." }
            }
        });

        // Reset forms and validation on modal close
        $('#add_Sop').on('hidden.bs.modal', function () {
            $("#store_Sop").validate().resetForm();
            $('#store_Sop')[0].reset();
            $('#store_Sop .is-invalid').removeClass('is-invalid');
        });

        $('#edit_Sop').on('hidden.bs.modal', function () {
            $("#update_Sop").validate().resetForm();
            $('#update_Sop')[0].reset();
            $('#update_Sop .is-invalid').removeClass('is-invalid');
        });

        $('#store_Sop').submit(function(e) {
            e.preventDefault();

            if (!$('#store_Sop').valid()) {
                return;
            }

            const btn = $('#AddSop');
            btn.prop('disabled', true).text('Creating...');

            $.ajax({
                url: "{{ route('admin.settings.sop_document.store') }}",
                method: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    toastr.success('Document added successfully!');
                    $('#add_Sop').modal('hide');
                    setTimeout(() => location.reload(), 1000);
                },
                error: function(xhr) {
                    btn.prop('disabled', false).text('New Document');
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong while adding the document.');
                }
            });
        });

        // Edit button click
        $(document).on('click', '.btn-edit-sop', function(e) {
            e.preventDefault();
            let id = $(this).data('id');

            $('#editSopSection').val($(this).data('section'));
            $('#editSopNumber').val($(this).data('number'));
            $('#editSopName').val($(this).data('name'));
            $('#editSopRevision').val($(this).data('revision'));
            $('#editSopDate').val($(this).data('date'));
            $('#editSopOrder').val($(this).data('order'));
            $('#editSopFile').text($(this).data('file')).attr('href', "{{ asset('sop-documents') }}/" + $(this).data('file'));

            $('#update_Sop').attr('action', "{{ url('admin/settings/sop_document/update') }}/" + id);
            $('#edit_Sop').modal('show');
        });

        $('#update_Sop').submit(function(e) {
            e.preventDefault();

            if (!$('#update_Sop').valid()) {
                return;
            }

            const btn = $('#btnUpdateSop');
            btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: $(this).attr('action'),
                method: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    toastr.success('Document updated successfully!');
                    $('#edit_Sop').modal('hide');
                    setTimeout(() => location.reload(), 1000);
                },
                error: function(xhr) {
                    btn.prop('disabled', false).text('Save Changes');
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong while updating the document.');
                }
            });
        });

        // Delete button click
        $(document).on('click', '.btn-delete-sop', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            let name = $(this).data('name');

            Swal.fire({
                title: 'Delete document?',
                text: name,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                confirmButtonColor: '#d33'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                $.ajax({
                    url: "{{ url('admin/settings/sop_document/delete') }}/" + id,
                    method: "POST",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        toastr.success('Document deleted successfully!');
                        setTimeout(() => location.reload(), 1000);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong while deleting the document.');
                    }
                });
            });
        });

        // Sections
        function addSopSection() {
            $('#sectionModalLabel').text('New Section');
            $('#form_Section').attr('action', "{{ route('admin.settings.sop_section.store') }}");
            $('#section_Sop').modal('show');
        }

        $(document).on('click', '.btn-edit-section', function(e) {
            e.preventDefault();
            $('#sectionModalLabel').text('Edit Section');
            $('#sectionName').val($(this).data('name'));
            $('#sectionOrder').val($(this).data('order'));
            $('#form_Section').attr('action', "{{ url('admin/settings/sop_section/update') }}/" + $(this).data('id'));
            $('#section_Sop').modal('show');
        });

        $("#form_Section").validate({
            ...sopValidation,
            rules: {
                name: { required: true, maxlength: 255 },
                sort_order: { digits: true }
            },
            messages: {
                name: { required: "Please enter the section name.", maxlength: "Section name must not exceed 255 characters." },
                sort_order: { digits: "Display order must be a whole number." }
            }
        });

        $('#section_Sop').on('hidden.bs.modal', function () {
            $("#form_Section").validate().resetForm();
            $('#form_Section')[0].reset();
            $('#form_Section .is-invalid').removeClass('is-invalid');
        });

        $('#form_Section').submit(function(e) {
            e.preventDefault();

            if (!$('#form_Section').valid()) {
                return;
            }

            const btn = $('#btnSaveSection');
            btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: $(this).attr('action'),
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    toastr.success(response.message);
                    $('#section_Sop').modal('hide');
                    setTimeout(() => location.reload(), 1000);
                },
                error: function(xhr) {
                    btn.prop('disabled', false).text('Save Section');
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong while saving the section.');
                }
            });
        });

        $(document).on('click', '.btn-delete-section', function(e) {
            e.preventDefault();
            let id = $(this).data('id');

            Swal.fire({
                title: 'Delete section?',
                text: $(this).data('name'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                confirmButtonColor: '#d33'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                $.ajax({
                    url: "{{ url('admin/settings/sop_section/delete') }}/" + id,
                    method: "POST",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        toastr.success(response.message);
                        setTimeout(() => location.reload(), 1000);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong while deleting the section.');
                    }
                });
            });
        });
    </script>
@endpush
