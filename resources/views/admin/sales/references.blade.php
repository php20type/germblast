@extends('admin.includes.layout')

@section('title', 'References')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/corporate-tools.css') }}?v={{ filemtime(public_path('css/corporate-tools.css')) }}">
@endpush

@section('content')
    <div class="companies-section my-4">
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                @include('admin.sales.sidebar')

                <!-- Main Content -->
                <div class="col-md-10 p-0">
                    <div class="main-content">

                        <!-- Header -->
                        <div class="heading-area-sec mb-4">
                            <div class="left-part-sec">
                                <h3 class="mb-1">REFERENCE LIST <span style="font-size: 24px;">📌</span></h3>
                                <p class="text-muted mb-0">Reference documents for the sales team.</p>
                            </div>
                        </div>

                        <div class="px-4 pb-4">
                            <div class="resource-card">
                                <div class="card-header">
                                    <h5>Reference List</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="resource-list">
                                        @forelse($references as $reference)
                                            <li><a href="{{ asset('reference-documents/' . $reference->file_path) }}" class="resource-link" target="_blank">{{ $reference->title }}</a></li>
                                        @empty
                                            <li class="text-muted">No references available.</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
