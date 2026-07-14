@extends('docs.main')
@section('title', 'Leave')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Leave') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Leave module enables employees and administrators to manage leave types, submit leave requests, define leave policies, and monitor employee leave balances in a centralized interface.') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#leave-types">{{ translate('Leave Types') }}</a></li>
                    <li class="text-primary"><a href="#leave-applications">{{ translate('Leave Applications') }}</a></li>
                    <li class="text-primary"><a href="#leave-policy">{{ translate('Leave Policy') }}</a></li>
                    <li class="text-primary"><a href="#leave-balance">{{ translate('Leave Balance') }}</a></li>
                </ul>
            </div>

            <section id="leave-types">
                <h2 class="fw-bold mt-5">{{ translate('Leave Types') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Leave Types define the different categories of leave available in the system, such as annual leave, sick leave, or emergency leave.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all leave types') }}</li>
                        <li class="text-secondary">{{ translate('Create a new leave type') }}</li>
                        <li class="text-secondary">{{ translate('Edit an existing leave type') }}</li>
                        <li class="text-secondary">{{ translate('Delete unused or outdated leave types') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/leave/type/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Leave → Types') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/leave-type.png') }}" class="card-img-top"
                            alt="Leave Type screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to define the available leave categories and ensure each type is configured correctly.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Each leave type should be clearly named and easy for employees to understand.') }}
                            </li>
                            <li>{{ translate('Leave types are used when employees submit leave requests.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="leave-applications" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Leave Applications') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Leave Applications allow employees to request leave and let managers or administrators review, approve, or reject those requests.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Submit a new leave request') }}</li>
                        <li class="text-secondary">{{ translate('View the status of leave requests') }}</li>
                        <li class="text-secondary">{{ translate('Approve or reject requests') }}</li>
                        <li class="text-secondary">{{ translate('Edit or delete pending leave requests') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/leave/application/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Leave → Applications') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/leave-application.png') }}" class="card-img-top"
                            alt="Leave Application screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to track employee leave requests from submission to approval.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Requests should include the correct leave type and dates.') }}</li>
                            <li>{{ translate('Managers should review the request before approving it.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="leave-policy" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Leave Policy') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Leave Policy defines the rules that control how leave is granted, approved, and calculated.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View available leave policies') }}</li>
                        <li class="text-secondary">{{ translate('Create or update leave rules') }}</li>
                        <li class="text-secondary">{{ translate('Keep leave rules consistent across the system') }}</li>
                        <li class="text-secondary">{{ translate('Set limits and conditions for each leave type') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/leave/policy/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Leave → Policy') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Leave-Policy.png') }}" class="card-img-top"
                            alt="Leave Policy screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('This page helps administrators define the rules that govern leave eligibility and approval.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Policy settings affect how leave balances and approvals are calculated.') }}
                            </li>
                            <li>{{ translate('Review policy rules carefully before applying changes.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="leave-balance" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Leave Balance') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Leave Balance shows the remaining leave days available to each employee for each leave type.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View leave balances by employee') }}</li>
                        <li class="text-secondary">{{ translate('Check remaining days for each leave type') }}</li>
                        <li class="text-secondary">{{ translate('Support leave planning and approval decisions') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/leave/balance/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Leave → Balance') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/leave-balance.png') }}" class="card-img-top"
                            alt="Leave Balance screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to review how much leave each employee has remaining.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Leave balances should be updated regularly to reflect approved leave requests.') }}
                            </li>
                            <li>{{ translate('Accurate balances help avoid over-approving leave.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
