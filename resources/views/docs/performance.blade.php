@extends('docs.main')
@section('title', 'Performance')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Performance') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Performance module enables organizations to define performance indicators, manage employee goals, conduct review cycles, and evaluate employee performance through a structured appraisal process.') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#indicator-categories">{{ translate('Indicator Categories') }}</a></li>
                    <li class="text-primary"><a href="#indicators">{{ translate('Indicators') }}</a></li>
                    <li class="text-primary"><a href="#goal-types">{{ translate('Goal Types') }}</a></li>
                    <li class="text-primary"><a href="#goals">{{ translate('Goals') }}</a></li>
                    <li class="text-primary"><a href="#review-cycles">{{ translate('Review Cycles') }}</a></li>
                    <li class="text-primary"><a href="#employee-reviews">{{ translate('Employee Reviews') }}</a></li>
                </ul>
            </div>

            <section id="indicator-categories">
                <h2 class="fw-bold mt-5">{{ translate('Indicator Categories') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Indicator Categories group performance indicators into logical sections such as quality, productivity, or communication.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all indicator categories') }}</li>
                        <li class="text-secondary">{{ translate('Create a new category') }}</li>
                        <li class="text-secondary">{{ translate('Edit existing categories') }}</li>
                        <li class="text-secondary">{{ translate('Delete unused categories') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/performance/indicator_category/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Performance → Indicator Categories') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Indicator-Category.png') }}" class="card-img-top"
                            alt="Indicator Categories screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to organize performance indicators into categories that match your evaluation framework.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Good category structure helps make evaluations clearer and easier to manage.') }}
                            </li>
                            <li>{{ translate('Categories should reflect the main focus areas of employee performance.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="indicators" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Indicators') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Indicators define the specific measures used to evaluate employee performance, such as punctuality, quality of work, or collaboration.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create new performance indicators') }}</li>
                        <li class="text-secondary">{{ translate('Edit existing indicators') }}</li>
                        <li class="text-secondary">{{ translate('Assign indicators to categories') }}</li>
                        <li class="text-secondary">{{ translate('Remove indicators that are no longer needed') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/performance/indicator/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Performance → Indicators') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Indicator.png') }}" class="card-img-top"
                            alt="Indicators screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to define the individual measures that will be used during performance reviews.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Each indicator should be clear and measurable.') }}</li>
                            <li>{{ translate('Well-defined indicators improve the fairness of performance evaluations.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="goal-types" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Goal Types') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Goal Types classify the different kinds of objectives employees can work toward, such as personal goals or team goals.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all goal types') }}</li>
                        <li class="text-secondary">{{ translate('Create a new goal type') }}</li>
                        <li class="text-secondary">{{ translate('Edit an existing goal type') }}</li>
                        <li class="text-secondary">{{ translate('Remove outdated goal types') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/performance/goal_type/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Performance → Goal Types') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Goal-Type.png') }}" class="card-img-top"
                            alt="Goal Types screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to define the categories of goals employees can set.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Goal types should match the organization’s business priorities.') }}</li>
                            <li>{{ translate('They help keep goals consistent across teams.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="goals" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Goals') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Goals represent the objectives employees work toward during a review period and are used to measure progress and achievement.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create employee goals') }}</li>
                        <li class="text-secondary">{{ translate('Track progress toward goals') }}</li>
                        <li class="text-secondary">{{ translate('Update goals when business priorities change') }}</li>
                        <li class="text-secondary">{{ translate('Review completed goals') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/performance/goal/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Performance → Goals') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Goal.png') }}" class="card-img-top"
                            alt="Goals screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to define goals and follow employee progress over time.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Goals should be realistic and aligned with team objectives.') }}</li>
                            <li>{{ translate('Regular updates help keep performance discussions meaningful.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="review-cycles" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Review Cycles') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Review Cycles organize the timing of evaluations and determine when performance reviews are conducted.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create a review cycle') }}</li>
                        <li class="text-secondary">{{ translate('Set the cycle period') }}</li>
                        <li class="text-secondary">{{ translate('Manage review schedules') }}</li>
                        <li class="text-secondary">{{ translate('Track completed and ongoing cycles') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/performance/review_cycle/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Performance → Review Cycles') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Review-Cycle.png') }}" class="card-img-top"
                            alt="Review Cycles screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to plan and manage the evaluation period for employees.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Review cycles should be scheduled in advance to avoid delays.') }}</li>
                            <li>{{ translate('They help keep appraisals consistent and organized.') }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="employee-reviews" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Employee Reviews') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Employee Reviews capture the final evaluation results for each employee, based on goals and indicators.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View employee review records') }}</li>
                        <li class="text-secondary">{{ translate('Create or update reviews') }}</li>
                        <li class="text-secondary">{{ translate('Track review outcomes') }}</li>
                        <li class="text-secondary">
                            {{ translate('Support decision-making for promotions or development') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/performance/employee_review/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Performance → Employee Reviews') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Employees-Review.png') }}" class="card-img-top"
                            alt="Employee Reviews screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to record final evaluation results for employees after each review cycle.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Reviews should be based on documented goals and indicators.') }}</li>
                            <li>{{ translate('Accurate review records support fair employee development decisions.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
