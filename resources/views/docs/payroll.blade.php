@extends('docs.main')
@section('title', 'Payroll')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Payroll') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Payroll module enables organizations to define salary components, assign salaries to employees, process payroll runs, manage payroll details, and generate payslips for each pay period.') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#salary-components">{{ translate('Salary Components') }}</a></li>
                    <li class="text-primary"><a href="#employee-salaries">{{ translate('Employee Salaries') }}</a></li>
                    <li class="text-primary"><a href="#payroll-runs">{{ translate('Payroll Runs') }}</a></li>
                    <li class="text-primary"><a href="#payroll-details">{{ translate('Payroll Details') }}</a></li>
                    <li class="text-primary"><a href="#payslips">{{ translate('Payslips') }}</a></li>
                </ul>
            </div>

            <section id="salary-components">
                <h2 class="fw-bold mt-5">{{ translate('Salary Components') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Salary Components define the individual earning and deduction items that make up an employee\'s salary structure. Components can be either fixed amounts or calculated as a percentage of the basic salary. Earnings (such as allowances, bonuses) increase the net pay, while Deductions (such as insurance, taxes) decrease it.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all salary components in a paginated table') }}</li>
                        <li class="text-secondary">{{ translate('Create new salary components with name and type') }}</li>
                        <li class="text-secondary">
                            {{ translate('Set component as fixed amount or percentage of basic salary') }}</li>
                        <li class="text-secondary">{{ translate('Edit existing salary components') }}</li>
                        <li class="text-secondary">{{ translate('Delete unused salary components') }}</li>
                        <li class="text-secondary">{{ translate('Search and filter salary components') }}</li>
                    </ul>

                    <h5 class="fw-bold">{{ translate('Fields') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ translate('Field') }}</th>
                                    <th>{{ translate('Description') }}</th>
                                    <th>{{ translate('Required') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ translate('Component Name') }}</td>
                                    <td>{{ translate('The name of the salary component (e.g., House Rent, Travel Allowance, Health Insurance)') }}
                                    </td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Type') }}</td>
                                    <td>{{ translate('Determines whether the component is an Earning (adds to pay) or a Deduction (subtracts from pay)') }}
                                    </td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Fixed Amount') }}</td>
                                    <td>{{ translate('A fixed monetary value for the component (e.g., 5000 for a fixed allowance)') }}
                                    </td>
                                    <td><span class="text-muted">{{ translate('Optional') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Percentage of Basic') }}</td>
                                    <td>{{ translate('A percentage of the employee\'s basic salary (e.g., 10% of basic as house rent)') }}
                                    </td>
                                    <td><span class="text-muted">{{ translate('Optional') }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/payroll/salary_component/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Payroll → Salary Component') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Salary-Component.png') }}" class="card-img-top"
                            alt="Salary Components screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to define all salary components that will be used across employee salary structures.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('A component can have either a Fixed Amount OR a Percentage of Basic, but not both.') }}
                            </li>
                            <li>{{ translate('Earnings increase the employee\'s gross pay, while Deductions decrease the net pay.') }}
                            </li>
                            <li>{{ translate('Well-defined salary components ensure accurate and transparent payroll calculations.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="employee-salaries" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Employee Salaries') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Employee Salary management allows you to assign salary structures to employees, including their basic salary and the specific earning and deduction components applicable to each employee.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all employee salary records') }}</li>
                        <li class="text-secondary">{{ translate('Assign a basic salary to an employee') }}</li>
                        <li class="text-secondary">{{ translate('Select which salary components apply to each employee') }}
                        </li>
                        <li class="text-secondary">{{ translate('Edit existing employee salary structures') }}</li>
                        <li class="text-secondary">{{ translate('Delete employee salary records') }}</li>
                        <li class="text-secondary">{{ translate('Search for specific employee salaries') }}</li>
                    </ul>

                    <h5 class="fw-bold">{{ translate('Fields') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ translate('Field') }}</th>
                                    <th>{{ translate('Description') }}</th>
                                    <th>{{ translate('Required') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ translate('Employee') }}</td>
                                    <td>{{ translate('The employee to whom the salary structure will be assigned') }}</td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Basic Salary') }}</td>
                                    <td>{{ translate('The base salary amount for the employee before any additions or deductions') }}
                                    </td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Salary Components') }}</td>
                                    <td>{{ translate('Select the earning and deduction components that apply to this employee from the predefined Salary Components list') }}
                                    </td>
                                    <td><span class="text-muted">{{ translate('Optional') }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/payroll/employee_salary/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Payroll → Employee Salary') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Employee-Salary.png') }}" class="card-img-top"
                            alt="Employee Salaries screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to define the salary structure for each employee in your organization.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Each employee can have one active salary structure at a time.') }}
                            </li>
                            <li>{{ translate('The basic salary is used as the base for calculating percentage-based components.') }}
                            </li>
                            <li>{{ translate('Only components that are already defined in Salary Components can be assigned to employees.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="payroll-runs" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Payroll Runs') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Payroll Runs represent the process of calculating payroll for a specific pay period. When a payroll run is created, the system automatically calculates each employee\'s earnings, deductions, overtime, leave adjustments, and net pay based on their assigned salary structure and attendance records.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all payroll runs organized by month and year') }}
                        </li>
                        <li class="text-secondary">{{ translate('Create a new payroll run for a selected period') }}</li>
                        <li class="text-secondary">{{ translate('Set the pay date for the payroll run') }}</li>
                        <li class="text-secondary">
                            {{ translate('Automatically generate payroll details for all active employees') }}</li>
                        <li class="text-secondary">{{ translate('Edit payroll run details') }}</li>
                        <li class="text-secondary">{{ translate('Delete payroll runs before finalization') }}</li>
                        <li class="text-secondary">{{ translate('Search for specific payroll runs') }}</li>
                    </ul>

                    <h5 class="fw-bold">{{ translate('Fields') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ translate('Field') }}</th>
                                    <th>{{ translate('Description') }}</th>
                                    <th>{{ translate('Required') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ translate('Month') }}</td>
                                    <td>{{ translate('The month for which the payroll is being processed') }}</td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Year') }}</td>
                                    <td>{{ translate('The year for which the payroll is being processed') }}</td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Pay Date') }}</td>
                                    <td>{{ translate('The date on which salaries will be paid to employees') }}</td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Working Days') }}</td>
                                    <td>{{ translate('Automatically calculated working days for the selected payroll period') }}
                                    </td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/payroll/payroll_run/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Payroll → Payroll Run') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Payroll-Run.png') }}" class="card-img-top"
                            alt="Payroll Runs screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to initiate and manage the payroll processing cycle for each pay period.') }}
                            </p>
                        </div>
                    </div>

                    <h5 class="fw-bold mt-4">{{ translate('Payroll Calculation Flow') }}</h5>
                    <div class="mx-2">
                        <p class="text-secondary">
                            {{ translate('When a payroll run is processed, the system performs the following calculations for each employee:') }}
                        </p>
                        <ol class="text-secondary">
                            <li>{{ translate('Retrieve the employee\'s basic salary and assigned salary components (earnings & deductions)') }}
                            </li>
                            <li>{{ translate('Calculate total earnings (fixed amount components + percentage-based components)') }}
                            </li>
                            <li>{{ translate('Calculate total deductions (fixed amount components + percentage-based components)') }}
                            </li>
                            <li>{{ translate('Compute overtime hours based on attendance records and overtime policy') }}
                            </li>
                            <li>{{ translate('Calculate overtime pay using the configured overtime rate') }}</li>
                            <li>{{ translate('Determine leave counts (paid, unpaid) and calculate unpaid leave deductions') }}
                            </li>
                            <li>{{ translate('Calculate Loss of Pay (LOP) days and deductions') }}</li>
                            <li>{{ translate('Compute Gross Pay = Basic Salary + Total Earnings + Overtime Pay') }}</li>
                            <li>{{ translate('Compute Net Pay = Gross Pay − Total Deductions − Unpaid Leave Amount − LOP Amount') }}
                            </li>
                        </ol>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Payroll can only be run once per month per employee. Duplicate runs for the same period are prevented.') }}
                            </li>
                            <li>{{ translate('The overtime policy must be active and configured before running payroll.') }}
                            </li>
                            <li>{{ translate('Attendance records for the selected period must be complete and accurate for correct payroll calculation.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="payroll-details" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Payroll Details') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Payroll Details provide a comprehensive breakdown of each employee\'s pay calculation within a payroll run. This section displays the full calculation including attendance, earnings, deductions, leave adjustments, and the final net pay for every employee.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">
                            {{ translate('View detailed payroll breakdown for all employees in a payroll run') }}</li>
                        <li class="text-secondary">
                            {{ translate('See individual employee attendance summary (working days, present, absent, leaves)') }}
                        </li>
                        <li class="text-secondary">
                            {{ translate('Review earnings from basic salary and salary components') }}</li>
                        <li class="text-secondary">{{ translate('View deductions applied to each employee') }}</li>
                        <li class="text-secondary">{{ translate('Check overtime hours and overtime pay') }}</li>
                        <li class="text-secondary">{{ translate('Review leave-based deductions (unpaid leave, LOP)') }}
                        </li>
                        <li class="text-secondary">{{ translate('Edit individual payroll detail entries') }}</li>
                        <li class="text-secondary">
                            {{ translate('Search for specific employees within payroll details') }}</li>
                    </ul>

                    <h5 class="fw-bold">{{ translate('Fields') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ translate('Field') }}</th>
                                    <th>{{ translate('Description') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ translate('Employee') }}</td>
                                    <td>{{ translate('Employee name and code') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Basic Salary') }}</td>
                                    <td>{{ translate('The base salary for the period') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Working Days') }}</td>
                                    <td>{{ translate('Total working days in the period') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Present Days') }}</td>
                                    <td>{{ translate('Days the employee attended work') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Paid Leaves') }}</td>
                                    <td>{{ translate('Leaves that are paid (e.g., annual leave, sick leave with pay)') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Unpaid Leaves') }}</td>
                                    <td>{{ translate('Leaves without pay') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('LOP Days') }}</td>
                                    <td>{{ translate('Loss of Pay days (absent without leave)') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Overtime Hours') }}</td>
                                    <td>{{ translate('Total overtime hours worked') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Overtime Amount') }}</td>
                                    <td>{{ translate('Total overtime pay calculated at the configured rate') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Component Earnings') }}</td>
                                    <td>{{ translate('Sum of all earning components (allowances, bonuses, etc.)') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Component Deductions') }}</td>
                                    <td>{{ translate('Sum of all deduction components (insurance, taxes, etc.)') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Unpaid Amount') }}</td>
                                    <td>{{ translate('Deduction for unpaid leave days') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('LOP Amount') }}</td>
                                    <td>{{ translate('Deduction for loss of pay days') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Gross Pay') }}</td>
                                    <td>{{ translate('Basic Salary + Component Earnings + Overtime Amount') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Net Pay') }}</td>
                                    <td>{{ translate('Gross Pay − Deductions − Unpaid Amount − LOP Amount (final take-home pay)') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/payroll/payroll_detail/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Payroll → Payroll Detail') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Payroll-Details.png') }}" class="card-img-top"
                            alt="Payroll Details screen">

                        <div class="card-footer border-bottom bg-white">
                            <p class="mb-0 text-center text-muted small">{{ translate('Payroll Details — List View') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Payroll-More-Details.png') }}" class="card-img-top"
                            alt="Payroll More Details screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-center text-muted small">
                                {{ translate('Payroll Details — Employee Breakdown') }}</p>
                        </div>

                        <div class="card-footer bg-white border-top-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to review the complete payroll calculation breakdown for all employees in a pay period.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Payroll Details are automatically generated when a Payroll Run is created.') }}
                            </li>
                            <li>{{ translate('You can manually adjust individual payroll detail entries if corrections are needed.') }}
                            </li>
                            <li>{{ translate('Changes to payroll details will be reflected in the corresponding payslip.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="payslips" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Payslips') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Payslip section provides a month-by-month view of all employee payslips. Each payslip displays the employee\'s earnings, deductions, attendance summary, and net pay for the selected month. You can change the status of payslips (Generated, Approved, Paid) and view detailed pay stubs in a side panel.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">
                            {{ translate('Monthly navigation to view payslips for any month of the year') }}</li>
                        <li class="text-secondary">
                            {{ translate('View key metrics: Net Pay Total, Paid Count, Pending Count, Total Employees') }}
                        </li>
                        <li class="text-secondary">
                            {{ translate('View payslip summary in a table with employee details, pay date, net pay, and status') }}
                        </li>
                        <li class="text-secondary">
                            {{ translate('Change payslip status between Generated, Approved, and Paid') }}</li>
                        <li class="text-secondary">{{ translate('View detailed pay stub in an interactive side panel') }}
                        </li>
                        <li class="text-secondary">{{ translate('Search for specific employees by name or ID') }}</li>
                        <li class="text-secondary">{{ translate('Filter and paginate payslip records') }}</li>
                    </ul>

                    <h5 class="fw-bold">{{ translate('Payslip Statuses') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ translate('Status') }}</th>
                                    <th>{{ translate('Description') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge-status b-generated">{{ translate('Generated') }}</span></td>
                                    <td>{{ translate('The payslip has been created but not yet reviewed or approved') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="badge-status b-approved">{{ translate('Approved') }}</span></td>
                                    <td>{{ translate('The payslip has been reviewed and approved for payment') }}</td>
                                </tr>
                                <tr>
                                    <td><span class="badge-status b-paid">{{ translate('Paid') }}</span></td>
                                    <td>{{ translate('The salary has been disbursed to the employee') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h5 class="fw-bold">{{ translate('Pay Stub Sections') }}</h5>
                    <div class="mx-2">
                        <p class="text-secondary">
                            {{ translate('When viewing a payslip detail in the side panel, the following sections are displayed:') }}
                        </p>
                        <ul class="text-secondary">
                            <li><b>{{ translate('Employee Info') }}</b> —
                                {{ translate('Employee name, code, photo, and pay date') }}</li>
                            <li><b>{{ translate('Attendance Summary') }}</b> —
                                {{ translate('Working days, present days, absent days, paid leave, unpaid leave, LOP days, effective paid days, and overtime hours') }}
                            </li>
                            <li><b>{{ translate('Gross Pay Calculation') }}</b> —
                                {{ translate('Basic salary, component earnings, total earnings, LOP deduction, overtime earnings, and gross pay') }}
                            </li>
                            <li><b>{{ translate('Earnings / Allowances') }}</b> —
                                {{ translate('Detailed list of all earning components with their amounts') }}</li>
                            <li><b>{{ translate('Deductions') }}</b> —
                                {{ translate('Detailed list of all deduction components with their amounts') }}</li>
                            <li><b>{{ translate('Net Pay') }}</b> —
                                {{ translate('Final take-home pay after all earnings and deductions') }}</li>
                        </ul>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/payroll/payslip/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Payroll → Payslip') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Payslips.png') }}" class="card-img-top"
                            alt="Payslips screen">

                        <div class="card-footer border-bottom bg-white">
                            <p class="mb-0 text-center text-muted small">{{ translate('Payslips — List View') }}</p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Pay-Stub.png') }}" class="card-img-top"
                            alt="Pay Stub screen" style="max-width: 80%; margin: 0 auto; display: block;">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-center text-muted small">
                                {{ translate('Payslips — Pay Stub Side Panel') }}</p>
                        </div>

                        <div class="card-footer bg-white border-top-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to review, approve, and track employee payslips for each pay period.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Payslips are generated automatically when a payroll run is created.') }}
                            </li>
                            <li>{{ translate('The payslip status lifecycle is: Generated → Approved → Paid.') }}
                            </li>
                            <li>{{ translate('Only payslips with "Generated" status can be edited. Approved and Paid payslips are locked.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
