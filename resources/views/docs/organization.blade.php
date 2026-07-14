@extends('docs.main')
@section('title', 'Organization Structure')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Organization Structure') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Organization Structure module helps you manage the main organizational records that define branches, departments, designations, and related administrative elements.') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#branch">{{ translate('Branch') }}</a></li>
                    <li class="text-primary"><a href="#department">{{ translate('Department') }}</a></li>
                    <li class="text-primary"><a href="#designation">{{ translate('Designation') }}</a></li>
                    <li class="text-primary"><a href="#award-type">{{ translate('Award Type') }}</a></li>
                    <li class="text-primary"><a href="#document-type">{{ translate('Document Type') }}</a></li>
                    <li class="text-primary"><a href="#holiday">{{ translate('Holiday') }}</a></li>
                    <li class="text-primary"><a href="#announcement">{{ translate('Announcement') }}</a></li>
                </ul>
            </div>

            <section id="branch">
                <h2 class="fw-bold mt-5">{{ translate('Branch') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Manage the company branches or offices and link each branch to the related organizational setup.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create and update branch records') }}</li>
                        <li class="text-secondary">{{ translate('Assign the correct branch details to each office') }}</li>
                        <li class="text-secondary">{{ translate('Maintain a clear company location structure') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="http://hr.test/employee_master/branch/list">http://hr.test/employee_master/branch/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Master → Branch') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Branch.png') }}" class="card-img-top"
                            alt="Branch screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to manage the company branches or offices in a consistent and organized way.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Branches should reflect the real physical or operational locations of the company.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="department" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Department') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Create and maintain departments that represent the main functional units of the organization.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create and manage department records') }}</li>
                        <li class="text-secondary">{{ translate('Group employees by business function') }}</li>
                        <li class="text-secondary">{{ translate('Keep the structure consistent across the company') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="http://hr.test/employee_master/department/list">http://hr.test/employee_master/department/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Master → Department') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Department.png') }}" class="card-img-top"
                            alt="Department screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to define the departments that organize the company into functional units.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="designation" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Designation') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Define job titles and designations to support employee profiles and reporting structures.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create and maintain titles and role names') }}</li>
                        <li class="text-secondary">{{ translate('Support clear job-level definitions') }}</li>
                        <li class="text-secondary">
                            {{ translate('Improve organizational clarity for employees and managers') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="http://hr.test/employee_master/designation/list">http://hr.test/employee_master/designation/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Employee Master → Designation') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Designation.png') }}" class="card-img-top"
                            alt="Designation screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to define the job titles that represent the roles inside the organization.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="award-type" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Award Type') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Set up the types of awards that can be assigned to employees as part of recognition programs.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create award categories') }}</li>
                        <li class="text-secondary">{{ translate('Support recognition and reward processes') }}</li>
                        <li class="text-secondary">{{ translate('Keep award naming consistent') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="http://hr.test/organization_structure/award_type/list">http://hr.test/organization_structure/award_type/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Organization Structure → Award Type') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Award-Type.png') }}" class="card-img-top"
                            alt="Award Type screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to define the recognized award categories used in employee appreciation programs.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="document-type" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Document Type') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Manage the document categories used for employee and organizational records.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create document categories') }}</li>
                        <li class="text-secondary">{{ translate('Organize files by type') }}</li>
                        <li class="text-secondary">{{ translate('Keep records easier to manage') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="http://hr.test/organization_structure/document_type/list">http://hr.test/organization_structure/document_type/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Organization Structure → Document Type') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Document-Type.png') }}" class="card-img-top"
                            alt="Document Type screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to define the categories of documents stored and managed in the system.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="holiday" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Holiday') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Configure official holidays and special leave dates for the organization.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Add public and company holidays') }}</li>
                        <li class="text-secondary">{{ translate('Plan leave calendars accurately') }}</li>
                        <li class="text-secondary">{{ translate('Support business planning and staffing') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="http://hr.test/organization_structure/holiday/list">http://hr.test/organization_structure/holiday/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Organization Structure → Holiday') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Holiday.png') }}" class="card-img-top"
                            alt="Holiday screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to manage the official holidays and special non-working days in the organization.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="announcement" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Announcement') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Publish internal announcements to communicate important updates to employees.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Post internal messages and updates') }}</li>
                        <li class="text-secondary">{{ translate('Share important company news') }}</li>
                        <li class="text-secondary">{{ translate('Keep employees informed on time') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="http://hr.test/organization_structure/announcement/list">http://hr.test/organization_structure/announcement/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Organization Structure → Announcement') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Announcement.png') }}" class="card-img-top"
                            alt="Announcement screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to share official announcements and important updates across the organization.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
