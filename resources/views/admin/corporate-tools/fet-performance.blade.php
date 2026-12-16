@extends('admin.includes.layout')

@section('title', 'FET Performance')

@push('styles')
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

                    <!-- Header matching GermBlast standard layout -->
                    <div class="heading-area-sec mb-3 flex-wrap gap-2">
                        <div class="left-part-sec">
                            <h3 class="mb-1">FET Performance</h3>
                            <p class="text-muted mb-0">Profitability - 30 day span &middot; Last Updated: {{ now()->format('m/d/y') }}</p>
                        </div>
                    </div>

                    <!-- 30 day navigation -->
                    <div class="filter-section py-3 px-3 px-md-4 mx-2 mx-md-4 my-3 rounded-3 border bg-white" style="border-color: #e5e7eb !important;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div>
                                <h4 class="mb-0 fw-bold text-dark" style="font-size: 18px;">{{ $start->format('m/d/y') }} - {{ $end->format('m/d/y') }}</h4>
                            </div>
                            <div class="d-flex align-items-center flex-wrap gap-1 bg-light p-1 rounded-3 border" style="border-color: #e5e7eb !important;">
                                <a href="{{ route('admin.corporate-tools.fet-performance', ['date' => $end->copy()->subDays(30)->toDateString()]) }}" class="calendar-nav-btn"><i class="fas fa-chevron-left me-1" style="font-size: 10px;"></i> Previous 30</a>
                                <span class="text-muted opacity-25 px-1">|</span>
                                <a href="{{ route('admin.corporate-tools.fet-performance', ['date' => $end->copy()->addDays(30)->toDateString()]) }}" class="calendar-nav-btn">Next 30 <i class="fas fa-chevron-right ms-1" style="font-size: 10px;"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Job cards -->
                    <div class="row g-3 mx-2 mb-3">
                        @forelse($cards as $card)
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="section-card p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                        <h6 class="mb-0 fw-bold">{{ $card['customer'] }}</h6>
                                        <span class="text-muted">{{ $card['date'] }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                                        <span class="text-muted">{{ $card['office'] }}</span>
                                        <span class="fw-semibold">{{ $card['owner'] ?: '-' }}</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered text-center text-nowrap mb-0" style="font-size: 13px;">
                                            <thead>
                                                <tr>
                                                    <th>Reg</th>
                                                    <th>OT</th>
                                                    <th>Total</th>
                                                    <th>Budget</th>
                                                    <th>Actual</th>
                                                    <th>Ratio</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{ number_format($card['reg'], 2) }}</td>
                                                    <td>{{ number_format($card['ot'], 2) }}</td>
                                                    <td>{{ number_format($card['total'], 2) }}</td>
                                                    <td class="text-end">${{ number_format($card['budget'], 2) }}</td>
                                                    <td class="text-end">${{ number_format($card['actual'], 2) }}</td>
                                                    <td class="{{ $card['danger'] ? 'text-danger fw-bold' : '' }}">{{ number_format($card['ratio'], 2) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="section-card p-3 text-center text-muted">No service orders found for this period.</div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Owner summaries -->
                    @foreach($summaries as $summary)
                    <div class="section-card p-3 mx-2 mb-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h5 class="mb-0">{{ $summary['owner'] }}</h5>
                            <span class="badge bg-success fs-6">{{ number_format($summary['ratio'], 2) }}</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table text-nowrap mb-0">
                                <tbody>
                                    <tr>
                                        <th># Leads Owned</th>
                                        <td>{{ $summary['leads_owned'] }}</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <th>Budget Over/Under</th>
                                        <td>{{ $summary['budget_over_under'] < 0 ? '-' : '' }}${{ number_format(abs($summary['budget_over_under']), 2) }}</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <th>Biggest Miss (ratio)</th>
                                        <td>{{ $summary['biggest_miss_ratio']['customer'] }}</td>
                                        <td>{{ number_format($summary['biggest_miss_ratio']['value'], 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Biggest Miss ($)</th>
                                        <td>{{ $summary['biggest_miss_amount']['customer'] }}</td>
                                        <td>{{ $summary['biggest_miss_amount']['value'] < 0 ? '-' : '' }}${{ number_format(abs($summary['biggest_miss_amount']['value']), 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
