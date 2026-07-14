@extends('docs.main')
@section('title', 'Attendance')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Attendance') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Attendance module helps employees and administrators track working hours, attendance records, and attendance requests in one place. It makes it easier to review presence, manage regularization requests, and follow attendance policies.') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#attendance-records">{{ translate('Attendance Records') }}</a></li>
                    <li class="text-primary"><a href="#timesheets">{{ translate('Timesheets') }}</a></li>
                    <li class="text-primary"><a href="#biometric">{{ translate('Biometric') }}</a></li>
                    <li class="text-primary"><a href="#regularization">{{ translate('Regularization') }}</a></li>
                    <li class="text-primary"><a href="#policy">{{ translate('Policy') }}</a></li>
                </ul>
            </div>

            <section id="attendance-records">
                <h2 class="fw-bold mt-5">{{ translate('Attendance Records') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Attendance Records section allows users to review daily attendance details for employees, including presence status, working hours, and attendance date.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View attendance records by employee and date') }}</li>
                        <li class="text-secondary">{{ translate('Filter records by month and year') }}</li>
                        <li class="text-secondary">{{ translate('Search by employee name') }}</li>
                        <li class="text-secondary">{{ translate('Review attendance history easily') }}</li>
                        <li class="text-secondary">{{ translate('View attendance status for each working day') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/attendance/attendance_record/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Attendance → Attendance Record') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>
                        <img src="{{ main_path() . asset('docs/img/attendance-record.png') }}" class="card-img-top"
                            alt="Attendance record screen">
                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('This screen shows the attendance list for employees, where you can review daily attendance status and filter records by date or employee.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Attendance records depend on the assigned shift and attendance policy.') }}
                            </li>
                            <li>{{ translate('Only users with the proper permissions can update attendance information.') }}
                            </li>
                            <li>{{ translate('Each mark in the table represents the attendance status for that day.') }}
                            </li>
                            <li>{{ translate('Attendance records created through Manual Entry or Regularization can be edited by clicking the attendance mark.') }}
                            </li>
                            <li>{{ translate('Attendance records imported from Biometric devices are read-only and cannot be edited.') }}
                            </li>
                            <li>{{ translate('Biometric records are protected to preserve the integrity of the original attendance data.') }}
                            </li>
                            <li>{{ translate('Marks are used to make attendance easier to understand at a glance.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="timesheets" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Timesheets') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Timesheets section helps users manage employee working times, review daily entries, and keep attendance information organized for reporting and payroll purposes.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create and edit timesheet entries') }}</li>
                        <li class="text-secondary">{{ translate('View timesheet lists and search results') }}</li>
                        <li class="text-secondary">{{ translate('Delete incorrect records when needed') }}</li>
                        <li class="text-secondary">{{ translate('Record project working hours') }}</li>
                        <li class="text-secondary">{{ translate('Track hours spent on projects') }}</li>
                        <li class="text-secondary">
                            {{ translate('Keep attendance data updated for payroll and reporting') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/attendance/timesheet/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Attendance → Timesheet') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/timesheet.png') }}" class="card-img-top"
                            alt="Timesheet screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to manage timesheet entries, review work hours, and keep employee attendance records accurate.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Use timesheets to keep work hours accurate and consistent.') }}</li>
                            <li>{{ translate('Check the date and employee details before saving changes.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="biometric" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Biometric') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Biometric section is used to manage attendance devices and attendance data linked to biometric recognition systems.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View biometric records') }}</li>
                        <li class="text-secondary">{{ translate('Import biometric attendance data') }}</li>
                        <li class="text-secondary">{{ translate('Search biometric data easily') }}</li>
                        <li class="text-secondary">{{ translate('Remove outdated or incorrect entries') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/attendance/biometric/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Attendance → Biometric') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/biometric.png') }}" class="card-img-top"
                            alt="Biometric screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('This screen is used to review biometric entries and verify that attendance data from devices is recorded correctly.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Biometric information should be reviewed regularly to ensure attendance accuracy.') }}
                            </li>
                            <li>{{ translate('Incorrect entries may affect the attendance report.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="regularization" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Regularization') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Regularization section allows users to request corrections for attendance mistakes such as late arrival, missed punch, or incorrect records.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Submit a regularization request') }}</li>
                        <li class="text-secondary">{{ translate('Track the current request status') }}</li>
                        <li class="text-secondary">{{ translate('Update or delete a pending request') }}</li>
                        <li class="text-secondary">{{ translate('Approve or reject attendance correction requests') }}</li>
                        <li class="text-secondary">{{ translate('Search requests by employee or date') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/attendance/regularization/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Attendance → Regularization') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/regularization.png') }}" class="card-img-top"
                            alt="Regularization screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to submit or review attendance correction requests and follow the status of each request.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Provide a clear reason when submitting a regularization request.') }}</li>
                            <li>{{ translate('Approved requests will be reflected in the attendance history.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="policy" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Policy') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Policy section defines the attendance rules that apply to employees, such as work hours, late rules, and other attendance standards.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View available attendance policies') }}</li>
                        <li class="text-secondary">{{ translate('Create and update policies') }}</li>
                        <li class="text-secondary">{{ translate('Activate or deactivate policies') }}</li>
                        <li class="text-secondary">{{ translate('Keep attendance rules consistent across the system') }}
                        </li>
                        <li class="text-secondary">{{ translate('Configure grace periods') }}</li>
                        <li class="text-secondary">{{ translate('Configure overtime settings') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/attendance/policy/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Attendance → Policy') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/attendance-policy.png') }}" class="card-img-top"
                            alt="Attendance policy screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('This page shows the attendance rules and policies that affect how employee attendance is calculated and reviewed.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Policies directly affect attendance calculations and reporting.') }}</li>
                            <li>{{ translate('Review policy settings carefully before making changes.') }}</li>
                            <li>{{ translate('Overtime policies define how extra working hours are calculated and paid according to the attendance rules.') }}
                            </li>
                            <li>{{ translate('These policies help determine the employee\'s additional compensation for overtime work.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
