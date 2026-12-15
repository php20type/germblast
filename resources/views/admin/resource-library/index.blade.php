@extends('admin.includes.layout')

@section('title', 'Resource Library')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/corporate-tools.css') }}?v={{ filemtime(public_path('css/corporate-tools.css')) }}">
@endpush

@section('content')
<div class="companies-section my-4">
    <div class="container-fluid">
        <div class="main-content">

            <!-- Header -->
            <div class="heading-area-sec mb-4">
                <div class="left-part-sec">
                    <h3 class="mb-1">RESOURCE LIBRARY</h3>
                    <p class="text-muted mb-0">This page displays SOPs and other learning resources.</p>
                </div>
            </div>

            <div class="px-4 pb-4">
                @foreach($sections as $section)
                    <div class="resource-card">
                        <div class="card-header">
                            <h5>{{ $section->name }}</h5>
                        </div>
                        <div class="card-body">
                            @if($section->documents->whereNotNull('sop_number')->isNotEmpty())
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th width="12%">SOP Number</th>
                                                <th>Protocol Name</th>
                                                <th width="10%" class="text-center">Revision #</th>
                                                <th width="14%">Revision Date</th>
                                                <th width="10%">Link to PDF</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($section->documents as $item)
                                                <tr>
                                                    <td>{{ $item->sop_number }}</td>
                                                    <td>{{ $item->name }}</td>
                                                    <td class="text-center">{{ $item->revision }}</td>
                                                    <td>{{ $item->revision_date }}</td>
                                                    <td><a href="{{ asset('sop-documents/' . $item->file_path) }}" class="resource-link" target="_blank">PDF Link</a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <ul class="resource-list">
                                    @foreach($section->documents as $item)
                                        <li><a href="{{ asset('sop-documents/' . $item->file_path) }}" class="resource-link" target="_blank">{{ $item->name }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
