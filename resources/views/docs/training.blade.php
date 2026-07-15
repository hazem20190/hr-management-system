@extends('docs.main')
@section('title', 'Training')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Training') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Training module enables organizations to define training types, create training programs, conduct assessments, manage training sessions, and track employee participation in training activities.') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#training-types">{{ translate('Training Types') }}</a></li>
                    <li class="text-primary"><a href="#training-programs">{{ translate('Training Programs') }}</a></li>
                    <li class="text-primary"><a href="#training-assessments">{{ translate('Training Assessments') }}</a>
                    </li>
                    <li class="text-primary"><a href="#training-sessions">{{ translate('Training Sessions') }}</a></li>
                    <li class="text-primary"><a href="#employee-trainings">{{ translate('Employee Trainings') }}</a></li>
                </ul>
            </div>

            <section id="training-types">
                <h2 class="fw-bold mt-5">{{ translate('Training Types') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Training Types categorize training programs into logical groups such as technical, soft skills, compliance, or leadership development.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all training types') }}</li>
                        <li class="text-secondary">{{ translate('Create a new training type') }}</li>
                        <li class="text-secondary">{{ translate('Edit existing training types') }}</li>
                        <li class="text-secondary">{{ translate('Delete unused training types') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/training/training_type/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Training → Training Type') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Training-Type.png') }}" class="card-img-top"
                            alt="Training Types screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to organize training programs by type to make them easier to manage and search.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('A well-organized training type structure helps employees find relevant programs quickly.') }}
                            </li>
                            <li>{{ translate('Types should reflect the main categories of training offered in your organization.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="training-programs" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Training Programs') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Training Programs define the specific courses or learning activities offered to employees, including details such as description, duration, and associated training type.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all training programs') }}</li>
                        <li class="text-secondary">{{ translate('Create new training programs') }}</li>
                        <li class="text-secondary">{{ translate('Edit existing programs') }}</li>
                        <li class="text-secondary">{{ translate('Assign training types to programs') }}</li>
                        <li class="text-secondary">{{ translate('Remove programs that are no longer offered') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/training/training_program/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Training → Training Program') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Training-Program.png') }}" class="card-img-top"
                            alt="Training Programs screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to create and manage the training courses available to employees.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Programs should include clear descriptions and expected outcomes.') }}</li>
                            <li>{{ translate('Well-defined programs make it easier for employees to choose relevant training.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="training-assessments" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Training Assessments') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Training Assessments allow administrators to create evaluation forms to measure employee understanding and knowledge after completing a training program.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all training assessments') }}</li>
                        <li class="text-secondary">{{ translate('Create new assessments') }}</li>
                        <li class="text-secondary">{{ translate('Edit existing assessments') }}</li>
                        <li class="text-secondary">{{ translate('Define assessment questions') }}</li>
                        <li class="text-secondary">{{ translate('Remove assessments no longer in use') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/training/training_assessment/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Training → Training Assessment') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Training-Assessment.png') }}" class="card-img-top"
                            alt="Training Assessments screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to design assessments that evaluate the effectiveness of training programs.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Assessments help measure how well employees have understood the training material.') }}
                            </li>
                            <li>{{ translate('Well-designed assessments provide valuable feedback for improving future programs.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="training-sessions" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Training Sessions') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Training Sessions represent scheduled instances of training programs, including date, time, location, trainer, and enrolled participants.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all training sessions') }}</li>
                        <li class="text-secondary">{{ translate('Schedule new training sessions') }}</li>
                        <li class="text-secondary">{{ translate('Update session details') }}</li>
                        <li class="text-secondary">{{ translate('Enroll employees in sessions') }}</li>
                        <li class="text-secondary">{{ translate('Cancel or reschedule sessions') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/training/training_session/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Training → Training Session') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Training-Session.png') }}" class="card-img-top"
                            alt="Training Sessions screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to schedule and manage the delivery of training programs to employees.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Sessions should be scheduled in advance with clear dates and locations.') }}
                            </li>
                            <li>{{ translate('Proper session management ensures employees can plan and attend training effectively.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="employee-trainings" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Employee Trainings') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Employee Trainings track the enrollment, attendance, and completion status of employees in training programs and sessions.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View employee training records') }}</li>
                        <li class="text-secondary">{{ translate('Enroll employees in training programs') }}</li>
                        <li class="text-secondary">{{ translate('Track attendance and completion status') }}</li>
                        <li class="text-secondary">{{ translate('Record training results and scores') }}</li>
                        <li class="text-secondary">{{ translate('Generate training history reports') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/training/employee_training/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Training → Employee Training') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Employee-Training.png') }}" class="card-img-top"
                            alt="Employee Trainings screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to manage employee participation and track training completion across the organization.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Accurate training records support employee development and career planning.') }}
                            </li>
                            <li>{{ translate('Regular tracking helps ensure training goals are being met across teams.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
