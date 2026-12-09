@extends('admin.includes.layout')

@section('title', 'Revenue Report')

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
                    
                    <!-- Header matching GermBlast standard layout -->
                    <div class="heading-area-sec mb-3">
                        <div class="left-part-sec">
                            <h3 class="mb-1">Revenue Report</h3>
                            <p class="text-muted mb-0">Last Updated: {{ now()->format('m/d/y') }}</p>
                        </div>
                    </div>
                    
                    <!-- Restyled Header Filter Control Bar (Matching Job Profitability exactly) -->
                    <div class="filter-section py-3 px-4 mx-4 my-3 rounded-3 border bg-white" style="border-color: #e5e7eb !important;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            
                            <!-- Left Side: Current Range Header -->
                            <div>
                                <h4 class="mb-0 fw-bold text-dark" style="font-size: 18px;">
                                    Month of: {{ $date->format('F Y') }}
                                </h4>
                            </div>

                            <!-- Right Side: Unified Navigation Segment Control -->
                            <div class="d-flex align-items-center flex-wrap gap-1 bg-light p-1 rounded-3 border" style="border-color: #e5e7eb !important;">
                                <a href="{{ route('admin.corporate-tools.revenue-report', ['date' => $date->copy()->subMonth()->toDateString()]) }}" class="calendar-nav-btn" title="Previous Month">
                                    <i class="fas fa-chevron-left me-1" style="font-size: 10px;"></i> Prev Month
                                </a>

                                <span class="text-muted opacity-25 px-1">|</span>

                                <a href="{{ route('admin.corporate-tools.revenue-report', ['date' => now()->toDateString()]) }}" class="calendar-nav-btn {{ $date->isCurrentMonth() ? 'btn-today' : '' }}">
                                    Current Month
                                </a>

                                <span class="text-muted opacity-25 px-1">|</span>

                                <a href="{{ route('admin.corporate-tools.revenue-report', ['date' => $date->copy()->addMonth()->toDateString()]) }}" class="calendar-nav-btn" title="Next Month">
                                    Next Month <i class="fas fa-chevron-right ms-1" style="font-size: 10px;"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                    
                    <!-- DataTables Exports and Actions Row -->
                    <div class="px-4 mb-2 d-flex align-items-center justify-content-center flex-wrap gap-2">
                        <a href="#" class="btn btn-sm btn-outline-secondary px-3 py-1 fw-bold" style="border-radius: 4px;">PDF</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary px-3 py-1 fw-bold" style="border-radius: 4px;">CSV</a>
                    </div>
                    
                    <!-- Table Container -->
                    <div class="px-4 pb-4">
                        <div class="table-responsive">
                            <table id="revenueTable" class="table table-hover w-100 equipment-report-table">
                                <thead>
                                    <tr>
                                        <th class="bg-light fw-bold text-dark border-end" style="border-color: #ddd !important; font-size: 14px;">Invoice #</th>
                                        <th class="bg-light fw-bold text-dark border-end" style="border-color: #ddd !important; font-size: 14px;">Client</th>
                                        <th class="bg-light fw-bold text-dark border-end" style="border-color: #ddd !important; font-size: 14px;">Date Invoiced</th>
                                        <th class="bg-light fw-bold text-dark border-end" style="border-color: #ddd !important; font-size: 14px;">Line Item</th>
                                        <th class="bg-light fw-bold text-dark border-end" style="border-color: #ddd !important; font-size: 14px;">Quantity</th>
                                        <th class="bg-light fw-bold text-dark border-end" style="border-color: #ddd !important; font-size: 14px;">Price</th>
                                        <th class="bg-light fw-bold text-dark" style="font-size: 14px;">Line Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($records as $record)
                                        <tr>
                                            <td class="text-dark">{{ $record['invoice_no'] }}</td>
                                            <td>
                                                @if($record['service_order_id'])
                                                    @can('service.fulfill_order.view')
                                                        <a href="{{ route('admin.lead.service.fulfill_order', $record['service_order_id']) }}" class="client-link">{{ $record['client'] }}</a>
                                                    @else
                                                        <span class="text-dark">{{ $record['client'] }}</span>
                                                    @endcan
                                                @else
                                                    <span class="text-dark">{{ $record['client'] }}</span>
                                                @endif
                                            </td>
                                            <td class="text-dark">{{ $record['date'] }}</td>
                                            <td class="text-dark">{{ $record['line_item'] }}</td>
                                            <td class="text-dark">{{ $record['qty'] }}</td>
                                            <td class="text-dark">{{ $record['price'] }}</td>
                                            <td class="text-dark">{{ $record['line_total'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" class="text-end fw-bold text-dark pe-3">Total Revenue:</td>
                                        <td class="fw-bold text-dark">${{ number_format($totalRevenue, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            // Initialize DataTable
            $('#revenueTable').DataTable({
                pageLength: 25,
                ordering: true,
                dom: '<"d-flex justify-content-between align-items-center mb-3"l f>r<"table-responsive"t><"d-flex justify-content-between align-items-center mt-3"i p>',
                language: {
                    search: '',
                    searchPlaceholder: 'Search...',
                    lengthMenu: 'Show _MENU_ entries',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    paginate: { previous: 'Previous', next: 'Next' }
                }
            });
        });
    </script>
@endpush
