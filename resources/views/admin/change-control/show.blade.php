@extends('admin.includes.layout')

@section('title', 'Change Request Detail')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('css/corporate-tools.css') }}?v={{ filemtime(public_path('css/corporate-tools.css')) }}">
@endpush

@section('content')
<div class="companies-section my-4">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            @include('admin.corporate-tools.sidebar')

            <!-- Main Content -->
            <div class="col-md-10 p-0">
                <div class="main-content">
                    
                    <!-- Header -->
                    <div class="heading-area-sec mb-3">
                        <div class="left-part-sec">
                            <h3 class="mb-1">CHANGE REQUEST DETAILS <span style="font-size: 24px;">🔄</span></h3>
                            <p class="text-muted mb-2">Request ID: #{{ $changeRequest->id }}</p>
                            
                            <div class="d-flex align-items-center gap-3 flex-wrap mt-2 mb-3">
                                @can('change_control.edit')
                                <div class="d-flex align-items-center gap-2 mb-0">
                                    <label class="text-muted mb-0 fw-semibold" style="font-size: 14px;">Request Status:</label>
                                    <select name="status" id="changeRequestStatusSelect" class="status-select" style="width: auto; min-width: 140px;">
                                        <option value="Open" {{ $changeRequest->status === 'Open' ? 'selected' : '' }}>Open</option>
                                        <option value="Approved" {{ $changeRequest->status === 'Approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="Rejected" {{ $changeRequest->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="Closed" {{ $changeRequest->status === 'Closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                </div>
                                @endcan
                                <span class="status-pill status-pill-{{ strtolower($changeRequest->status) }}" id="statusPillBadge">
                                    {{ \App\Helpers\Helper::statusLabel($changeRequest->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="right-part-sec">
                            <div>
                                <a class="btn btn-outline-dark" href="{{ route('admin.change-control.index') }}">
                                    BACK TO LIST
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- TABS -->
                    <div class="navbar-tabs px-4 mb-3">
                        <nav class="nav nav-tabs mb-0 flex-nowrap" id="changeRequestTabs" role="tablist">
                            <button class="nav-link active" id="details-tab" data-bs-toggle="tab"
                                data-bs-target="#details" type="button" role="tab" aria-controls="details"
                                aria-selected="true">
                                Request Info
                            </button>
                            <button class="nav-link" id="tasks-tab" data-bs-toggle="tab"
                                data-bs-target="#tasks" type="button" role="tab"
                                aria-controls="tasks" aria-selected="false">
                                Associated Tasks
                            </button>
                            <button class="nav-link" id="documentation-tab" data-bs-toggle="tab"
                                data-bs-target="#documentation" type="button" role="tab"
                                aria-controls="documentation" aria-selected="false">
                                Documentation & History
                            </button>
                        </nav>
                    </div>

                    <!-- Tab Content Section -->
                    <div class="tab-content px-4" id="changeRequestTabContent">

                        <!-- Details Tab -->
                        <div class="tab-pane fade show active" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="corp-section-card">
                                        <div class="section-header mb-3">
                                            <h5 class="section-title">Change Request Information</h5>
                                        </div>
                                        <div class="table-responsive">
<table class="table table-hover equipment-report-table">
                                            <tbody>
                                                <tr>
                                                    <th class="w-25">Title</th>
                                                    <td class="fw-semibold">{{ $changeRequest->title }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Description</th>
                                                    <td>{{ $changeRequest->description ?? 'No description provided.' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Requester</th>
                                                    <td>{{ $changeRequest->requester->name ?? 'System' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Created At</th>
                                                    <td>{{ $changeRequest->created_at->format('M d, Y h:i A') }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Last Updated</th>
                                                    <td>{{ $changeRequest->updated_at->format('M d, Y h:i A') }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tasks Tab -->
                        <div class="tab-pane fade" id="tasks" role="tabpanel" aria-labelledby="tasks-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="corp-section-card">
                                        <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                            <h5 class="section-title">Associated Tasks Checklist</h5>
                                            @can('change_control.edit')
                                            <button class="btn btn-export btn-sm" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                                                + ADD TASK
                                            </button>
                                            @endcan
                                        </div>

                                        <div class="table-responsive">
<table class="table table-hover equipment-report-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;"></th>
                                                    <th style="text-align: left !important;">Task Title</th>
                                                    <th>Assignee</th>
                                                    <th>Due Date</th>
                                                    <th style="width: 120px;">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($changeRequest->tasks as $task)
                                                    <tr>
                                                        <td style="text-align: center;">
                                                            <input type="checkbox" class="form-check-input task-checkbox" 
                                                                   data-url="{{ route('admin.change-control.task.status.update', [$changeRequest->id, $task->id]) }}"
                                                                   {{ $task->status === 'Completed' ? 'checked' : '' }}
                                                                   @cannot('change_control.edit') disabled @endcannot
                                                                   style="width: 18px; height: 18px; cursor: pointer;">
                                                        </td>
                                                        <td style="text-align: left !important;">
                                                            <span class="{{ $task->status === 'Completed' ? 'task-completed text-muted' : 'text-dark fw-medium' }}">
                                                                {{ $task->title }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">{{ $task->assignee->name ?? 'Unassigned' }}</td>
                                                        <td class="text-center">{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : '-' }}</td>
                                                        <td class="text-center">
                                                            <span class="badge rounded-pill {{ $task->status === 'Completed' ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size: 11px; padding: 5px 10px;">
                                                                {{ \App\Helpers\Helper::statusLabel($task->status) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted py-4">No tasks found.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Documentation Tab -->
                        <div class="tab-pane fade" id="documentation" role="tabpanel" aria-labelledby="documentation-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    
                                    <!-- Add Entry -->
                                    @can('change_control.edit')
                                    <div class="corp-section-card">
                                        <div class="section-header mb-3">
                                            <h5 class="section-title">Add Documentation / Log Entry</h5>
                                        </div>
                                        <form id="addDocumentationForm" action="{{ route('admin.change-control.documentation.store', $changeRequest->id) }}" method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label">Documentation Notes <span class="text-danger">*</span></label>
                                                <textarea class="form-control" name="notes" id="docNotes" rows="4" placeholder="Write documentation notes or logs here..." required></textarea>
                                            </div>
                                            <div class="text-end">
                                                <button type="submit" class="btn btn-primary px-4">Add Entry</button>
                                            </div>
                                        </form>
                                    </div>
                                    @endcan

                                    <!-- History & Timeline Logs -->
                                    <div class="corp-section-card">
                                        <div class="section-header mb-3">
                                            <h5 class="section-title">History & Timeline Logs</h5>
                                        </div>
                                        
                                        <div class="history-timeline-container">
                                            <div class="history-timeline-line"></div>
                                            <div id="historyTimelineBody">
                                                @forelse($changeRequest->documentations->sortByDesc('created_at') as $log)
                                                    <div class="timeline-item">
                                                        <div class="timeline-icon">
                                                            <i class="fas fa-history"></i>
                                                        </div>
                                                        <div class="history-card">
                                                            <div class="history-date">
                                                                {{ $log->created_at->format('M d, Y') }}<br>
                                                                <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                                                            </div>
                                                            <div class="history-content">
                                                                <div class="history-note">
                                                                    {{ $log->notes }}
                                                                </div>
                                                            </div>
                                                            <div class="history-user">
                                                                {{ $log->user->name ?? 'System' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="text-center text-muted py-4">No history logged yet.</div>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Task Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title" id="addTaskModalLabel">Add Associated Task</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addTaskForm" action="{{ route('admin.change-control.task.store', $changeRequest->id) }}" method="POST" class="company-form">
                    @csrf
                    <div class="row mx-0">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Task Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="taskTitle" name="title" required placeholder="e.g. Run tests on staging environment">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Assignee</label>
                                <select class="form-select" id="taskAssignee" name="assigned_to">
                                    <option value="">Unassigned</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Due Date</label>
                                <input type="date" class="form-control" id="taskDueDate" name="due_date">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Status Update Handler
            $('#changeRequestStatusSelect').on('change', function() {
                const newStatus = $(this).val();
                
                $.ajax({
                    url: '{{ route('admin.change-control.status.update', $changeRequest->id) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: newStatus
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Status updated successfully!');
                        
                        // Update pill classes and text
                        const pill = $('#statusPillBadge');
                        pill.text(newStatus.toUpperCase().replace(/_/g, ' '));
                        pill.removeClass().addClass('status-pill status-pill-' + newStatus.toLowerCase());
                        
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                    }
                });
            });

            // Task Checkbox Toggle Handler
            $('.task-checkbox').on('change', function() {
                const checkbox = $(this);
                const url = checkbox.data('url');
                const isChecked = checkbox.is(':checked');
                const newStatus = isChecked ? 'Completed' : 'Pending';

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: newStatus
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Task status updated!');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                        checkbox.prop('checked', !isChecked); // revert checkbox state
                    }
                });
            });

            // Validation Settings
            const validationSettings = {
                ignore: [],
                rules: {
                    title: { required: true },
                    notes: { required: true }
                },
                messages: {
                    title: { required: "Please enter a task title." },
                    notes: { required: "Please enter documentation notes." }
                },
                errorElement: 'span',
                errorClass: 'invalid-feedback d-block',
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                errorPlacement: function(error, element) {
                    if (element.parent('.input-group').length) {
                        error.insertAfter(element.parent());
                    } else {
                        error.insertAfter(element);
                    }
                }
            };

            $("#addTaskForm").validate(validationSettings);
            $("#addDocumentationForm").validate(validationSettings);

            // Add Task Form Submit
            $('#addTaskForm').submit(function(e) {
                e.preventDefault();

                const $form = $(this);
                const $submitBtn = $form.find('button[type="submit"]');

                if (!$form.valid()) return;

                $.ajax({
                    url: $form.attr('action'),
                    method: 'POST',
                    data: $form.serialize(),
                    beforeSend: function() {
                        $submitBtn.prop('disabled', true).text('Saving...');
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Task added successfully! Redirecting...');
                        $form[0].reset();
                        $('#addTaskModal').modal('hide');

                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong while adding the task.');
                        $submitBtn.prop('disabled', false).text('Save changes');
                    }
                });
            });

            // Add Documentation Form Submit
            $('#addDocumentationForm').submit(function(e) {
                e.preventDefault();

                const $form = $(this);
                const $submitBtn = $form.find('button[type="submit"]');

                if (!$form.valid()) return;

                $.ajax({
                    url: $form.attr('action'),
                    method: 'POST',
                    data: $form.serialize(),
                    beforeSend: function() {
                        $submitBtn.prop('disabled', true).text('Saving...');
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Entry added successfully! Redirecting...');
                        $form[0].reset();

                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong while adding the entry.');
                        $submitBtn.prop('disabled', false).text('Add Entry');
                    }
                });
            });
        });
    </script>
@endpush
