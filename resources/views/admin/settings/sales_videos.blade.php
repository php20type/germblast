@extends('admin.includes.layout')

@section('title', 'Sales Videos')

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
                                    <h3 class="mb-1">Sales Videos <span style="font-size: 24px;">📌</span></h3>
                                    <p class="text-muted mb-0">Manage the videos and audio shown on the Sales Videos page.</p>
                                </div>
                                <div class="right-part-sec mt-1">
                                    <a href="javascript:void(0);" class="btn btn-export" onclick="addSalesVideo()">Add Video</a>
                                </div>
                            </div>

                            <div class="px-4 pb-4">
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <h6 class="mb-0 text-uppercase">Sales Videos ({{ $totalCounts }})</h6>
                                    </div>

                                    <table class="table w-100 equipment-report-table mb-0" data-page-length="25">
                                        <thead>
                                            <tr>
                                                <th scope="col">Order</th>
                                                <th scope="col">Title</th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Link / File</th>
                                                <th scope="col" class="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($salesVideos as $salesVideo)
                                                <tr>
                                                    <td>{{ $salesVideo->sort_order }}</td>
                                                    <td>{{ $salesVideo->title }}</td>
                                                    <td>{{ ucfirst($salesVideo->type) }}</td>
                                                    <td>
                                                        @if($salesVideo->type == 'audio')
                                                            <a href="{{ asset('sales-audio/' . $salesVideo->file_path) }}" target="_blank">{{ $salesVideo->file_path }}</a>
                                                        @else
                                                            <a href="{{ $salesVideo->video_url }}" target="_blank">{{ $salesVideo->video_url }}</a>
                                                        @endif
                                                    </td>
                                                    <td class="text-end text-nowrap">
                                                        <a href="javascript:void(0);"
                                                           class="btn btn-outline-primary btn-sm btn-edit-video"
                                                           data-id="{{ $salesVideo->id }}"
                                                           data-title="{{ $salesVideo->title }}"
                                                           data-type="{{ $salesVideo->type }}"
                                                           data-url="{{ $salesVideo->video_url }}"
                                                           data-file="{{ $salesVideo->file_path }}"
                                                           data-order="{{ $salesVideo->sort_order }}">
                                                            Edit
                                                        </a>
                                                        <a href="javascript:void(0);"
                                                           class="btn btn-outline-danger btn-sm btn-delete-video"
                                                           data-id="{{ $salesVideo->id }}"
                                                           data-title="{{ $salesVideo->title }}">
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

    {{-- Add / Edit Video modal --}}
    <div class="modal fade" id="video_Modal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="videoModalLabel">New Video</h1>
                    <div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body ps-0">
                    <form class="company-form" action="" method="post" id="form_Video" enctype="multipart/form-data">
                        @csrf
                        <div class="row mx-0">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="videoTitle" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Type <span class="text-danger">*</span></label>
                                    <select name="type" id="videoType" class="form-select">
                                        <option value="video">Video (Vimeo / YouTube link)</option>
                                        <option value="audio">Audio (MP3 file)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3" id="videoUrlGroup">
                                <div class="form-group">
                                    <label class="form-label">Video URL <span class="text-danger">*</span></label>
                                    <input type="text" placeholder="e.g. https://player.vimeo.com/video/499242891" name="video_url" id="videoUrl" class="form-control" />
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3" id="videoFileGroup" style="display: none;">
                                <div class="form-group">
                                    <label class="form-label">Audio File <span class="text-danger">*</span></label>
                                    <input type="file" name="file" id="videoFile" class="form-control" accept=".mp3,.wav,.m4a" />
                                    <small class="text-muted" id="videoFileHint"></small>
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <div class="form-group">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" id="videoOrder" class="form-control" />
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="btnSaveVideo">Save Video</button>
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
        let currentAudioFile = '';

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

        function toggleVideoType() {
            const isAudio = $('#videoType').val() === 'audio';
            $('#videoUrlGroup').toggle(!isAudio);
            $('#videoFileGroup').toggle(isAudio);
        }

        $('#videoType').on('change', toggleVideoType);

        function addSalesVideo() {
            currentAudioFile = '';
            $('#videoModalLabel').text('New Video');
            $('#videoFileHint').text('');
            $('#form_Video').attr('action', "{{ route('admin.settings.sales_video.store') }}");
            toggleVideoType();
            $('#video_Modal').modal('show');
        }

        $(document).on('click', '.btn-edit-video', function(e) {
            e.preventDefault();
            currentAudioFile = $(this).data('file') || '';

            $('#videoModalLabel').text('Edit Video');
            $('#videoTitle').val($(this).data('title'));
            $('#videoType').val($(this).data('type'));
            $('#videoUrl').val($(this).data('url'));
            $('#videoOrder').val($(this).data('order'));
            $('#videoFileHint').text(currentAudioFile ? 'Current file: ' + currentAudioFile + '. Leave empty to keep it.' : '');
            $('#form_Video').attr('action', "{{ url('admin/settings/sales_video/update') }}/" + $(this).data('id'));
            toggleVideoType();
            $('#video_Modal').modal('show');
        });

        $("#form_Video").validate({
            ignore: [],
            rules: {
                title: { required: true, maxlength: 255 },
                video_url: {
                    required: function() { return $('#videoType').val() === 'video'; },
                    url: true,
                    maxlength: 255
                },
                file: {
                    required: function() { return $('#videoType').val() === 'audio' && !currentAudioFile; }
                },
                sort_order: { digits: true }
            },
            messages: {
                title: { required: "Please enter the title.", maxlength: "Title must not exceed 255 characters." },
                video_url: { required: "Please enter the video URL.", url: "Please enter a valid URL.", maxlength: "URL must not exceed 255 characters." },
                file: { required: "Please choose an audio file." },
                sort_order: { digits: "Display order must be a whole number." }
            },
            errorElement: 'span',
            errorClass: 'invalid-feedback d-block',
            highlight: function(element) { $(element).addClass('is-invalid'); },
            unhighlight: function(element) { $(element).removeClass('is-invalid'); },
            errorPlacement: function(error, element) { error.insertAfter(element); }
        });

        $('#video_Modal').on('hidden.bs.modal', function () {
            $("#form_Video").validate().resetForm();
            $('#form_Video')[0].reset();
            $('#form_Video .is-invalid').removeClass('is-invalid');
        });

        $('#form_Video').submit(function(e) {
            e.preventDefault();

            if (!$('#form_Video').valid()) {
                return;
            }

            const btn = $('#btnSaveVideo');
            btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: $(this).attr('action'),
                method: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    toastr.success(response.message);
                    $('#video_Modal').modal('hide');
                    setTimeout(() => location.reload(), 1000);
                },
                error: function(xhr) {
                    btn.prop('disabled', false).text('Save Video');
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong while saving the video.');
                }
            });
        });

        $(document).on('click', '.btn-delete-video', function(e) {
            e.preventDefault();
            let id = $(this).data('id');

            Swal.fire({
                title: 'Delete video?',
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
                    url: "{{ url('admin/settings/sales_video/delete') }}/" + id,
                    method: "POST",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        toastr.success(response.message);
                        setTimeout(() => location.reload(), 1000);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong while deleting the video.');
                    }
                });
            });
        });
    </script>
@endpush
