<!-- Sidebar -->
<aside class="col-lg-3 col-xl-2 p-0">

    <div class="sidebar shadow-sm border-end bg-white" style="min-height: 100vh;">

        <div class="sidebar-header px-3 py-4 border-bottom">

            <div class="d-flex align-items-center gap-2">
                <span class="sidebar-badge">
                    <i class="fa fa-folder-open"></i>
                </span>
                <h2 class="fw-bold mb-0 text-primary sidebar-title">
                    {{ translate('HR Docs') }}
                </h2>
            </div>

        </div>

        <div class="sidebar-body p-2">

            <ul id="sidebar-accordion" class="list-unstyled ps-0">

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#employee-collapse">
                        <i class="fa fa-users me-2 text-primary"></i>{{ translate('Employee Master') }}
                    </button>

                    <div class="collapse" id="employee-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.employee-master') }}#employees">{{ translate('Employees') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.employee-master') }}#shifts">{{ translate('Shifts') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#lifecycle-collapse">
                        <i class="fa fa-history me-2 text-primary"></i>{{ translate('Employee Lifecycle') }}
                    </button>

                    <div class="collapse" id="lifecycle-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.lifecycle') }}#award">{{ translate('Award') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.lifecycle') }}#promotion">{{ translate('Promotion') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.lifecycle') }}#transfer">{{ translate('Transfer') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.lifecycle') }}#warning">{{ translate('Warning') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.lifecycle') }}#resignation">{{ translate('Resignation') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.lifecycle') }}#termination">{{ translate('Termination') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.lifecycle') }}#trip">{{ translate('Trip') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.lifecycle') }}#complaint">{{ translate('Complaint') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#organization-collapse">
                        <i class="fa fa-sitemap me-2 text-primary"></i>{{ translate('Organization Structure') }}
                    </button>

                    <div class="collapse" id="organization-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.organization') }}#branch">{{ translate('Branch') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.organization') }}#department">{{ translate('Department') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.organization') }}#designation">{{ translate('Designation') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.organization') }}#award-type">{{ translate('Award Type') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.organization') }}#document-type">{{ translate('Document Type') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.organization') }}#holiday">{{ translate('Holiday') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.organization') }}#announcement">{{ translate('Announcement') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#attendance-collapse">
                        <i class="fa fa-clock me-2 text-primary"></i>{{ translate('Attendance') }}
                    </button>

                    <div class="collapse" id="attendance-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.attendance') }}#attendance-records">{{ translate('Attendance Records') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.attendance') }}#timesheets">{{ translate('Timesheets') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.attendance') }}#biometric">{{ translate('Biometric') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.attendance') }}#regularization">{{ translate('Regularization') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.attendance') }}#policy">{{ translate('Policy') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#leave-collapse">
                        <i class="fa fa-plane me-2 text-primary"></i>{{ translate('Leave') }}
                    </button>

                    <div class="collapse" id="leave-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.leave') }}#leave-types">{{ translate('Leave Types') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.leave') }}#leave-applications">{{ translate('Leave Applications') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.leave') }}#leave-policy">{{ translate('Leave Policy') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.leave') }}#leave-balance">{{ translate('Leave Balance') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#performance-collapse">
                        <i class="fa fa-chart-line me-2 text-primary"></i>{{ translate('Performance') }}
                    </button>

                    <div class="collapse" id="performance-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.performance') }}#indicator-categories">{{ translate('Indicator Categories') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.performance') }}#indicators">{{ translate('Indicators') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.performance') }}#goal-types">{{ translate('Goal Types') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.performance') }}#goals">{{ translate('Goals') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.performance') }}#review-cycles">{{ translate('Review Cycles') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.performance') }}#employee-reviews">{{ translate('Employee Reviews') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#recruitment-collapse">
                        <i class="fa fa-user-plus me-2 text-primary"></i>{{ translate('Recruitment') }}
                    </button>

                    <div class="collapse" id="recruitment-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#job-category">{{ translate('Job Category') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#job-type">{{ translate('Job Type') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#job-location">{{ translate('Job Location') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#question">{{ translate('Question') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#job-posting">{{ translate('Job Posting') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#candidate-source">{{ translate('Candidate Source') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#candidate">{{ translate('Candidate') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#candidate-assessment">{{ translate('Candidate Assessment') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#interview-type">{{ translate('Interview Type') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#interview-round">{{ translate('Interview Round') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#interview">{{ translate('Interview') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#interview-feedback">{{ translate('Interview Feedback') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#onboarding-checklist">{{ translate('Onboarding Checklist') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.recruitment') }}#checklist-item">{{ translate('Checklist Item') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#payroll-collapse">
                        <i class="fa fa-file-invoice-dollar me-2 text-primary"></i>{{ translate('Payroll') }}
                    </button>

                    <div class="collapse" id="payroll-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.payroll') }}#salary-components">{{ translate('Salary Components') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.payroll') }}#employee-salaries">{{ translate('Employee Salaries') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.payroll') }}#payroll-runs">{{ translate('Payroll Runs') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.payroll') }}#payroll-details">{{ translate('Payroll Details') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.payroll') }}#payslips">{{ translate('Payslips') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#asset-collapse">
                        <i class="fa fa-box me-2 text-primary"></i>{{ translate('Asset') }}
                    </button>

                    <div class="collapse" id="asset-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.asset') }}#asset-types">{{ translate('Asset Types') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.asset') }}#assets">{{ translate('Assets') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.asset') }}#asset-details">{{ translate('Asset Details') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.asset') }}#depreciation">{{ translate('Depreciation') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.asset') }}#dashboard">{{ translate('Dashboard') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

                <li class="mb-2">

                    <button type="button"
                        class="btn btn-toggle w-100 text-start rounded-3 px-3 py-2 fw-semibold text-dark"
                        data-bs-toggle="collapse" data-bs-target="#training-collapse">
                        <i class="fa fa-graduation-cap me-2 text-primary"></i>{{ translate('Training') }}
                    </button>

                    <div class="collapse" id="training-collapse" data-bs-parent="#sidebar-accordion">

                        <ul class="btn-toggle-nav list-unstyled small mt-2 ps-4">

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.training') }}#training-types">{{ translate('Training Types') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.training') }}#training-programs">{{ translate('Training Programs') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.training') }}#training-assessments">{{ translate('Training Assessments') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.training') }}#training-sessions">{{ translate('Training Sessions') }}</a>
                            </li>

                            <li class="mb-1">
                                <a class="text-secondary d-block py-1"
                                    href="{{ route('docs.training') }}#employee-trainings">{{ translate('Employee Trainings') }}</a>
                            </li>

                        </ul>

                    </div>

                </li>

            </ul>

        </div>

    </div>

</aside>
