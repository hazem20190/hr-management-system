@extends('docs.main')
@section('title', 'Employee Master')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Employee Master') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Employee Master module allows administrators to manage employee information and work shifts. It serves as the central location for creating, updating, and organizing employee records within the system') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#employees">{{ translate('Employees') }}</a></li>
                    <li class="text-primary"><a href="#shifts">{{ translate('Shifts') }}</a></li>
                </ul>
            </div>
            <section id="employees">

                <!-- Page Title -->
                <h2 class="fw-bold mt-5">{{ translate('Employees') }}</h2>
                <div class="mx-3">

                    <!-- Overview -->
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Employees page is used to manage all employee records.Administrators can create new employee profiles, updateexisting information, search employees, and view employeedetails.') }}
                    </p>

                    <!-- Features -->
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all employees') }}</li>
                        <li class="text-secondary">{{ translate('Search employees') }}</li>
                        <li class="text-secondary">{{ translate('Filter employee records') }}</li>
                        <li class="text-secondary">{{ translate('Add a new employee') }}</li>
                        <li class="text-secondary">{{ translate('Edit employee information') }}</li>
                        <li class="text-secondary">{{ translate('Delete employee records') }}</li>
                        <li class="text-secondary">{{ translate('View employee profile') }}</li>
                    </ul>

                    <!-- Navigation -->
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/employee_master/employee/list</a>
                                <br>
                                {{ translate(' Or click to ') }} <b>{{ translate('Employee Master → Employee') }}</b>
                                {{ translate('option from admin sidebar') }}
                            </p>
                        </div>
                        <img src="{{ main_path() . asset('docs/img/add-employee.png') }}" class="card-img-top"
                            alt="...">
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Employee Code must be unique.') }}</li>
                            <li>
                                {{ translate('Username, email, and phone number must also be unique if provided.') }}
                            </li>
                            <li>
                                {{ translate('Only authorized users can create, edit, or delete employee records.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="shifts" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Shifts') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Shifts module allows administrators to create and manage employee work schedules. Each shift defines the standard working hours and working days assigned to employees. Shift information is used by the attendance and payroll modules to calculate working hours, lateness, overtime, and other attendance-related metrics.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all available shifts') }}</li>
                        <li class="text-secondary">{{ translate('Create a new shift') }}</li>
                        <li class="text-secondary">{{ translate('Edit existing shifts') }}</li>
                        <li class="text-secondary">{{ translate('Delete inactive shifts') }}</li>
                        <li class="text-secondary">{{ translate('Define working hours') }}</li>
                        <li class="text-secondary">{{ translate('Configure working days') }}</li>
                        <li class="text-secondary">{{ translate('Enable or disable shifts') }}</li>
                    </ul>


                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/employee_master/shift/list</a>
                                <br>
                                {{ translate(' Or click to ') }} <b>{{ translate('Employee Master → Shifts') }}</b>
                                {{ translate('option from admin sidebar') }}
                            </p>
                        </div>
                        <img src="{{ main_path() . asset('docs/img/shifts.png') }}" class="card-img-top" alt="...">
                    </div>


                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Each shift name must be unique.') }}</li>
                            <li>
                                {{ translate('Only Active shifts can be assigned to employees.') }}
                            </li>
                            <li>
                                {{ translate('Changes to shift schedules may affect attendance records and payroll calculations.') }}
                            </li>
                            <li>
                                {{ translate('Working days determine the expected attendance schedule for assigned employees.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
