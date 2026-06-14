@extends('theme.main')

@section('title', translate('Payslips List'))
@section('css')
    <script type="text/javascript" src="{{ asset(main_path() . 'js/bootstrap-multiselect.js') }}"></script>
    <link rel="stylesheet" href="{{ asset(main_path() . 'css/bootstrap-multiselect.css') }}" type="text/css" />
    <script src="{{ asset(main_path() . 'js/bootstrap3-typeahead.js') }}"></script>
    <script src="{{ asset(main_path() . 'asset/room-reservation/js.js') }}"></script>
    <link href="{{ asset(main_path() . 'asset/room-reservation/style.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endsection
@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12 col-xl-12">
                @include('payroll.payslip.statuse_modal')

                <div class="card-box ajax-wrapper" id="payslips_table_wrapper" data-wrapper="payslips_table_wrapper">
                    @include('payroll.payslip.table')
                </div>

            </div>
        </div>
    </div>
@endsection
