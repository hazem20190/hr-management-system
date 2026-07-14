@extends('docs.main')
@section('title', 'Employee Lifecycle')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Employee Lifecycle') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Employee Lifecycle module helps organizations manage the full employee journey, from recognition and promotion to transfer, warning, resignation, and termination.') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#award">{{ translate('Award') }}</a></li>
                    <li class="text-primary"><a href="#promotion">{{ translate('Promotion') }}</a></li>
                    <li class="text-primary"><a href="#transfer">{{ translate('Transfer') }}</a></li>
                    <li class="text-primary"><a href="#warning">{{ translate('Warning') }}</a></li>
                    <li class="text-primary"><a href="#resignation">{{ translate('Resignation') }}</a></li>
                    <li class="text-primary"><a href="#termination">{{ translate('Termination') }}</a></li>
                    <li class="text-primary"><a href="#trip">{{ translate('Trip') }}</a></li>
                    <li class="text-primary"><a href="#complaint">{{ translate('Complaint') }}</a></li>
                </ul>
            </div>

            <section id="award">
                <h2 class="fw-bold mt-5">{{ translate('Award') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Use awards to recognize employees for achievements, service, or outstanding contributions.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Record employee awards and certificates') }}</li>
                        <li class="text-secondary">{{ translate('Link awards to the relevant employee profile') }}</li>
                        <li class="text-secondary">{{ translate('Maintain a history of recognition events') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">http://hr.test/EmployeeLifecycle/award/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Lifecycle → Award') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Award.png') }}" class="card-img-top" alt="Award screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('This section is used to record awards and keep a clear recognition history for employees.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded mt-3">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary mb-0">
                            <li>{{ translate('Keep award records accurate and linked to the correct employee profile.') }}
                            </li>
                            <li>{{ translate('Use the notes to capture the reason for recognition for future reference.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="promotion" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Promotion') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Promotions capture changes in employee grade or role and document the reason behind the change.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create promotion records') }}</li>
                        <li class="text-secondary">{{ translate('Assign a new designation when applicable') }}</li>
                        <li class="text-secondary">{{ translate('Track promotion history for each employee') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">http://hr.test/EmployeeLifecycle/promotion/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Lifecycle → Promotion') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>
                        <img src="{{ main_path() . asset('docs/img/Promotion.png') }}" class="card-img-top"
                            alt="Promotion screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to document employee promotions and keep role changes traceable.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded mt-3">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary mb-0">
                            <li>{{ translate('Promotions should be supported with a clear justification and approval context.') }}
                            </li>
                            <li>{{ translate('Keep historical changes consistent so reporting stays reliable.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="transfer" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Transfer') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Transfers are used when an employee moves to another branch, department, or position.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create transfer requests and records') }}</li>
                        <li class="text-secondary">{{ translate('Update branch, department, or designation details') }}
                        </li>
                        <li class="text-secondary">{{ translate('Maintain a complete transfer history') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">http://hr.test/EmployeeLifecycle/transfer/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Lifecycle → Transfer') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>
                        <img src="{{ main_path() . asset('docs/img/Transfer.png') }}" class="card-img-top"
                            alt="Transfer screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to manage employee transfers and keep organizational changes documented.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded mt-3">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary mb-0">
                            <li>{{ translate('Transfer details should match the employee’s current branch, department, and designation.') }}
                            </li>
                            <li>{{ translate('Record the effective date so future reports remain accurate.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="warning" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Warning') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Warnings are used to record disciplinary actions or performance-related concerns for employees.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Record warning details and reasons') }}</li>
                        <li class="text-secondary">{{ translate('Attach supporting documents when needed') }}</li>
                        <li class="text-secondary">{{ translate('Track follow-up actions related to warnings') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">http://hr.test/EmployeeLifecycle/warning/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Lifecycle → Warning') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>
                        <img src="{{ main_path() . asset('docs/img/Warning.png') }}" class="card-img-top"
                            alt="Warning screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to document warnings and support employee conduct management processes.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded mt-3">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary mb-0">
                            <li>{{ translate('Warnings should be documented fairly and with clear evidence.') }}</li>
                            <li>{{ translate('Attach supporting files when the case needs follow-up review.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="resignation" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Resignation') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Resignation records capture when an employee voluntarily leaves the organization.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Record employee resignation requests') }}</li>
                        <li class="text-secondary">{{ translate('Track resignation dates and reasons') }}</li>
                        <li class="text-secondary">{{ translate('Support follow-up administrative actions') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">http://hr.test/EmployeeLifecycle/resignation/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Lifecycle → Resignation') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>
                        <img src="{{ main_path() . asset('docs/img/Resignation.png') }}" class="card-img-top"
                            alt="Resignation screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to manage resignation cases and maintain a complete employee departure record.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded mt-3">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary mb-0">
                            <li>{{ translate('Capture the resignation reason and notice date for HR reporting.') }}</li>
                            <li>{{ translate('Keep the record updated as the exit process moves forward.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="termination" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Termination') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Termination records document the formal end of an employee relationship with the organization.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Record termination details') }}</li>
                        <li class="text-secondary">{{ translate('Track reasons and supporting documentation') }}</li>
                        <li class="text-secondary">{{ translate('Support HR and legal follow-up') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">http://hr.test/EmployeeLifecycle/termination/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Employee Lifecycle → Termination') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>
                        <img src="{{ main_path() . asset('docs/img/Termination.png') }}" class="card-img-top"
                            alt="Termination screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to record termination cases in a compliant and organized manner.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded mt-3">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary mb-0">
                            <li>{{ translate('Termination records should be supported by approved documentation.') }}</li>
                            <li>{{ translate('Use the note section for legal or policy-related context when needed.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="trip" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Trip') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Trips and related expenses let employees request business travel and keep reimbursement details in one place.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create travel requests') }}</li>
                        <li class="text-secondary">{{ translate('Track trip-related expenses') }}</li>
                        <li class="text-secondary">{{ translate('Support approvals and reimbursement workflows') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">http://hr.test/EmployeeLifecycle/trip/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Lifecycle → Trip') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>
                        <h6 class="fw-bold mt-1">Trip</h6>
                        <img src="{{ main_path() . asset('docs/img/Trip.png') }}" class="card-img-top"
                            alt="Trip screen">
                        <h6 class="fw-bold mt-4">Expense</h6>
                        <img src="{{ main_path() . asset('docs/img/Expense.png') }}" class="card-img-top"
                            alt="Expense screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('The first image shows the Trip page, and the second shows the Expense section linked to that trip for reimbursement details.') }}
                            </p>
                            <p class="mb-0 text-secondary mt-2">
                                {{ translate('Use this section to manage travel requests and related business expense processing.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded mt-3">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary mb-0">
                            <li>{{ translate('Trip requests should include travel dates and expected business purpose.') }}
                            </li>
                            <li>{{ translate('Attach receipts and notes to simplify reimbursement processing.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="complaint" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Complaint') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Complaints help employees or managers register workplace issues and follow them through resolution.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Submit and review complaint records') }}</li>
                        <li class="text-secondary">{{ translate('Track complaint status and follow-up') }}</li>
                        <li class="text-secondary">{{ translate('Support internal case management') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">http://hr.test/EmployeeLifecycle/complaint/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Lifecycle → Complaint') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>
                        <img src="{{ main_path() . asset('docs/img/Complaint.png') }}" class="card-img-top"
                            alt="Complaint screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to document workplace complaints and follow them through resolution steps.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded mt-3">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary mb-0">
                            <li>{{ translate('Complaint records should stay factual and tied to the relevant employee or manager.') }}
                            </li>
                            <li>{{ translate('Use the notes to record the status and next follow-up action.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
