@extends('theme.main')

@section('title', translate('expense List'))
@section('css')
    <script type="text/javascript" src="{{ asset(main_path() . 'js/bootstrap-multiselect.js') }}"></script>
    <link rel="stylesheet" href="{{ asset(main_path() . 'css/bootstrap-multiselect.css') }}" type="text/css" />
    <script src="{{ asset(main_path() . 'js/bootstrap3-typeahead.js') }}"></script>
    <script src="{{ asset(main_path() . 'asset/room-reservation/js.js') }}"></script>
    <link href="{{ asset(main_path() . 'asset/room-reservation/style.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .info-label {
            font-size: 0.75rem;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .bg-light-pink {
            background-color: lightpink;
        }

        .bg-light-green {
            background-color: lightgreen;
        }

        .bg-light-blue {
            background-color: lightblue;
        }

        .card {
            border: none;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            border-bottom: 1px solid #f0f0f0;
            padding: 0.75rem 1.25rem;
        }

        .summary-card .card-body {
            padding: 1.25rem 1rem;
        }

        .summary-card h3 {
            font-size: 1.6rem;
            font-weight: 600;
            margin-top: 6px;
        }

        .table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            font-weight: 600;
            color: #6c757d;
            border-top: none;
            border-bottom: 1px solid #e9ecef;
            padding: 10px 12px;
        }

        .table tbody td {
            padding: 10px 12px;
            vertical-align: middle;
            font-size: 0.875rem;
            color: #343a40;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .btaction {
            font-size: 0.8rem;
            color: #495057;
            font-weight: 500;
            padding: 4px 10px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            background: #fff;
        }

        .btaction:hover {
            background-color: #f8f9fa;
            text-decoration: none;
            color: #343a40;
        }

        .pagination-wrapper {
            padding: 12px 16px;
            border-top: 1px solid #f0f0f0;
        }

        .empty-state {
            padding: 3rem 1rem;
        }

        .empty-state i {
            font-size: 2.5rem;
            color: #ced4da;
            display: block;
            margin-bottom: 1rem;
        }
    </style>
@endsection
@section('content')

    @include('EmployeeLifecycle.expense.modal')
    <div class="content">
        <div class="container-fluid">

            <div class="d-flex justify-content-between align-items-center mb-1 p-1">
                <a class="btn btn-primary btn-sm" data-module="expense" data-table="#expense_table"
                    onclick="form_modal(this)" data-fields='["code","title"]'
                    data-route-store="{{ route('EmployeeLifecycle.expense.store') }}"
                    data-route-form="{{ route('EmployeeLifecycle.expense.form') }}?trip_id={{ $trip->id }}&employee_id={{ $trip->employee_id }}"
                    data-route-edit="{{ route('EmployeeLifecycle.expense.edit', ':id') }}"
                    data-route-update="{{ route('EmployeeLifecycle.expense.update', ':id') }}">
                    <i class="fas fa-plus"></i> {{ translate('Add Expense') }}
                </a>
                <a href="{{ route('EmployeeLifecycle.trip.list') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-arrow-left"></i> Back To Trip
                </a>
            </div>

            <div class="row p-1">
                {{-- Trip Information --}}
                <div class="col-12">
                    <div class="card mb-2">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Trip Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="info-label">Purpose</div>
                                    <p class="mb-0 font-weight-bold">{{ $trip->purpose ?? '--' }}</p>
                                </div>

                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="info-label">Destination</div>
                                    <p class="mb-0 font-weight-bold">{{ $trip->destination ?? '--' }}</p>
                                </div>

                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="info-label">Employee</div>
                                    <p class="mb-0 font-weight-bold">{{ $trip->employee->name ?? '--' }}</p>
                                </div>

                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="info-label">Status</div>
                                    <p class="mb-0">
                                        @if ($trip->status == 'planned')
                                            <span class="badge badge-warning">
                                                {{ translate('Planned') }}
                                            </span>
                                        @elseif ($trip->status == 'ongoing')
                                            <span class="badge badge-success">
                                                {{ translate('Ongoing') }}
                                            </span>
                                        @elseif ($trip->status == 'completed')
                                            <span class="badge badge-info">
                                                {{ translate('Completed') }}
                                            </span>
                                        @elseif ($trip->status == 'cancelled')
                                            <span class="badge badge-danger">
                                                {{ translate('Cancelled') }}
                                            </span>
                                        @endif
                                    </p>
                                </div>

                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="info-label">Start Date</div>
                                    <p class="mb-0">{{ $trip->start_date }}</p>
                                </div>

                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="info-label">End Date</div>
                                    <p class="mb-0">{{ $trip->end_date }}</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- Expense Summary --}}

                {{-- ======================= ADD AJAX for Summary Cards ==================== --}}
                <div class="col-12">
                    <div class="row mb-2">
                        <div class="col-lg-4 col-md-6 mb-2">
                            <div class="card bg-light-pink text-center h-100 summary-card">
                                <div class="card-body">
                                    <small class="text-muted text-uppercase font-weight-bold">Advance Amount</small>
                                    <h3 class="text-primary mb-0">${{ number_format($trip->advance_amount, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-2">
                            <div class="card bg-light-green text-center h-100 summary-card">
                                <div class="card-body">
                                    <small class="text-muted text-uppercase font-weight-bold">Reimbursable</small>
                                    <h3 class="text-success mb-0">${{ number_format($reimbursable, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-2">
                            <div class="card bg-light-blue text-center h-100 summary-card">
                                <div class="card-body">
                                    <small class="text-muted text-uppercase font-weight-bold">Total Expenses</small>
                                    <h3 class="text-info mb-0">
                                        ${{ number_format($trip->advance_amount + $reimbursable, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @include('EmployeeLifecycle.expense.table')

            </div>
        </div>
    @endsection

    @section('scripts')

    @endsection
