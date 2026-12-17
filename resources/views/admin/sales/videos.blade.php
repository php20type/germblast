@extends('admin.includes.layout')

@section('title', 'Sales Videos')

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
                                <h3 class="mb-1">SALES VIDEO TRAINING LIBRARY <span style="font-size: 24px;">🎥</span></h3>
                                <p class="text-muted mb-0">Training videos and audio for the sales team.</p>
                            </div>
                        </div>

                        <div class="px-4 pb-4">
                            <div class="row g-4">
                                @forelse($videos as $video)
                                    <div class="col-12 col-xl-6 py-2">
                                        <div class="card bg-white h-100 shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
                                            <div class="card-header bg-white py-3">
                                                <h6 class="mb-0 fw-bold">{{ $video->title }}</h6>
                                            </div>
                                            <div class="card-body p-0">
                                                @if($video->type == 'audio')
                                                    <div class="p-3">
                                                        <audio controls preload="none" class="w-100">
                                                            <source src="{{ asset('sales-audio/' . $video->file_path) }}" type="audio/mpeg">
                                                            Your browser does not support the audio element.
                                                        </audio>
                                                    </div>
                                                @else
                                                    <div class="ratio ratio-16x9" style="background: #000;">
                                                        <iframe src="{{ $video->embed_url }}" title="{{ $video->title }}" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen style="border: none; width: 100%; height: 100%;"></iframe>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-info mb-0">No sales videos available.</div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
