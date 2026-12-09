@extends('admin.includes.layout')

@section('title', 'Audits')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/operations.css') }}?v={{ filemtime(public_path('css/operations.css')) }}">
@endpush

@section('content')
    <div class="companies-section my-4">
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                @include('admin.operations.sidebar')

                <!-- Main Content -->
                <div class="col-md-10 p-0">
                    <div class="main-content">
                        
                        <div class="sales-dashboard">
                            <!-- Header -->
                            <div class="heading-area-sec mb-3">
                                <div class="left-part-sec">
                                    <h3 class="mb-1 text-uppercase">AUDITS</h3>
                                    <p class="text-muted mb-1">Overview of completed facility audits and their corresponding scores.</p>
                                    <p class="text-danger mb-0" style="font-size: 0.9rem;"><strong>Note:</strong> This page displays the list of finalized audits.</p>
                                </div>
                            </div>

                            <div class="px-4 pb-4">
                                <div class="mt-3">
                                    @forelse($audits as $audit)
                                        <div class="section-card">
                                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                                <div>
                                                    <h4 class="mb-1" style="font-size: 18px; font-weight: 600; color: #111827;">{{ $audit->serviceOrder->service->lead->company->name ?? 'testing' }}</h4>
                                                    <div class="text-muted small mb-3">Score {{ \App\Models\AuditSubmission::getAverageScore($audit->id) }}</div>
                                                    <a href="{{ route('admin.operations.audits.show', $audit->id) }}" class="btn btn-export">
                                                        Go To Audit
                                                    </a>
                                                </div>
                                                <div class="text-muted small mt-1">
                                                    Date of Audit {{ \Carbon\Carbon::parse($audit->scheduled_start_time)->format('m/d') }}
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-4 text-muted">No finalized audits found.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

