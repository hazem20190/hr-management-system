@extends('docs.main')
@section('title', 'Recruitment')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Recruitment') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Recruitment module helps organizations manage job openings, candidates, interviews, assessments, and onboarding in one structured process.') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#job-category">{{ translate('Job Category') }}</a></li>
                    <li class="text-primary"><a href="#job-type">{{ translate('Job Type') }}</a></li>
                    <li class="text-primary"><a href="#job-location">{{ translate('Job Location') }}</a></li>
                    <li class="text-primary"><a href="#question">{{ translate('Question') }}</a></li>
                    <li class="text-primary"><a href="#job-posting">{{ translate('Job Posting') }}</a></li>
                    <li class="text-primary"><a href="#candidate-source">{{ translate('Candidate Source') }}</a></li>
                    <li class="text-primary"><a href="#candidate">{{ translate('Candidate') }}</a></li>
                    <li class="text-primary"><a href="#candidate-assessment">{{ translate('Candidate Assessment') }}</a>
                    </li>
                    <li class="text-primary"><a href="#interview-type">{{ translate('Interview Type') }}</a></li>
                    <li class="text-primary"><a href="#interview-round">{{ translate('Interview Round') }}</a></li>
                    <li class="text-primary"><a href="#interview">{{ translate('Interview') }}</a></li>
                    <li class="text-primary"><a href="#interview-feedback">{{ translate('Interview Feedback') }}</a></li>
                    <li class="text-primary"><a href="#onboarding-checklist">{{ translate('Onboarding Checklist') }}</a>
                    </li>
                    <li class="text-primary"><a href="#checklist-item">{{ translate('Checklist Item') }}</a></li>
                </ul>
            </div>

            <section id="job-category">
                <h2 class="fw-bold mt-5">{{ translate('Job Category') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Use job categories to group vacancies by business function or role family.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create and maintain job categories') }}</li>
                        <li class="text-secondary">{{ translate('Keep hiring records structured by role family') }}</li>
                        <li class="text-secondary">{{ translate('Simplify reporting and filtering') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/job_category/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Job Category') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Job-Category.png') }}" class="card-img-top"
                            alt="Job Category screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('This section is used to define the main role groups used throughout recruitment.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="job-type" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Job Type') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Job types describe the employment arrangement such as full-time, part-time, contract, or temporary.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Define the available job arrangements') }}</li>
                        <li class="text-secondary">{{ translate('Assign the job type to new vacancies') }}</li>
                        <li class="text-secondary">{{ translate('Support better filtering for hiring teams') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/job_type/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Job Type') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Job-Type.png') }}" class="card-img-top"
                            alt="Job Type screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to standardize the employment model for every vacancy.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="job-location" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Job Location') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Job locations identify where the role is based, whether it is an office, branch, or remote position.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Register office or remote locations') }}</li>
                        <li class="text-secondary">{{ translate('Link locations to each posting') }}</li>
                        <li class="text-secondary">{{ translate('Support location-based staffing plans') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/job_location/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Job Location') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Job-Location.png') }}" class="card-img-top"
                            alt="Job Location screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to maintain the location data needed for every opening.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="question" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Question') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Questions are used for screening or assessment forms to evaluate candidate suitability.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create screening or assessment questions') }}</li>
                        <li class="text-secondary">{{ translate('Group questions for structured evaluations') }}</li>
                        <li class="text-secondary">{{ translate('Improve the consistency of candidate review') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/question/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Question') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Question.png') }}" class="card-img-top"
                            alt="Question screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to build the questions that support candidate screening steps.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="job-posting" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Job Posting') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Job postings represent the actual vacancies opened for applicants and internal hiring teams.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Publish open vacancies') }}</li>
                        <li class="text-secondary">{{ translate('Link postings to categories, types, and locations') }}
                        </li>
                        <li class="text-secondary">
                            {{ translate('Track the posting status through approval and publication') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/job_posting/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Job Posting') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Job-Posting.png') }}" class="card-img-top"
                            alt="Job Posting screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to manage vacancies from creation to publication.') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="candidate-source" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Candidate Source') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Candidate sources capture where applicants originated, such as referrals, job boards, or employee recommendations.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Record the source for each applicant') }}</li>
                        <li class="text-secondary">
                            {{ translate('Measure the effectiveness of each recruitment channel') }}</li>
                        <li class="text-secondary">{{ translate('Support stronger hiring planning decisions') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/candidate_source/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Candidate Source') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Candidate-Source.png') }}" class="card-img-top"
                            alt="Candidate Source screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to analyze which sources are generating the most successful candidates.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="candidate" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Candidate') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Candidates are the applicants moving through the selection and evaluation process.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Track applications and their current status') }}</li>
                        <li class="text-secondary">{{ translate('Save candidate details and contact information') }}</li>
                        <li class="text-secondary">{{ translate('Move suitable applicants to the next hiring stage') }}
                        </li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/candidate/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Candidate') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Candidate.png') }}" class="card-img-top"
                            alt="Candidate screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to manage applicants throughout the hiring pipeline.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="candidate-assessment" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Candidate Assessment') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Candidate assessments document the evaluation results gathered during the screening process.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Store assessment results for each candidate') }}</li>
                        <li class="text-secondary">{{ translate('Compare applicants using consistent criteria') }}</li>
                        <li class="text-secondary">{{ translate('Support better hiring decisions') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/candidate_assessment/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Recruitment → Candidate Assessment') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Candidate-Assessment.png') }}" class="card-img-top"
                            alt="Candidate Assessment screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to review applicant evaluations in a structured way.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="interview-type" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Interview Type') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Interview types define the format of the discussion, such as technical, HR, or manager interviews.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create interview type categories') }}</li>
                        <li class="text-secondary">{{ translate('Standardize interview stages') }}</li>
                        <li class="text-secondary">{{ translate('Improve hiring workflow consistency') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/interview_type/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Interview Type') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Interview-Type.png') }}" class="card-img-top"
                            alt="Interview Type screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to define the available interview formats for hiring teams.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="interview-round" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Interview Round') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Interview rounds define the sequence of evaluation stages for each candidate.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create round-based interview stages') }}</li>
                        <li class="text-secondary">{{ translate('Link the right interviewers to each round') }}</li>
                        <li class="text-secondary">{{ translate('Keep the process organized and traceable') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/interview_round/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Interview Round') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Interview-Round.png') }}" class="card-img-top"
                            alt="Interview Round screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to structure the stages of the interview process.') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="interview" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Interview') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Interviews track the actual meetings and scheduling details for each candidate.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Schedule interviews with candidates') }}</li>
                        <li class="text-secondary">{{ translate('Assign interviewers and track outcomes') }}</li>
                        <li class="text-secondary">{{ translate('Move candidates forward based on results') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/interview/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Interview') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Interview.png') }}" class="card-img-top"
                            alt="Interview screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to manage interview scheduling and results.') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="interview-feedback" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Interview Feedback') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Interview feedback stores the comments and evaluations provided by interviewers after each meeting.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Keep feedback in one centralized place') }}</li>
                        <li class="text-secondary">{{ translate('Capture interviewer comments and ratings') }}</li>
                        <li class="text-secondary">{{ translate('Support final hiring recommendations') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/interview_feedback/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Recruitment → Interview Feedback') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Interview-Feedback.png') }}" class="card-img-top"
                            alt="Interview Feedback screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to collect and review interviewer feedback consistently.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="onboarding-checklist" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Onboarding Checklist') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Onboarding checklists help teams organize the tasks needed to prepare a new hire for a successful start.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Create checklists for onboarding workflows') }}</li>
                        <li class="text-secondary">{{ translate('Assign ownership for each task') }}</li>
                        <li class="text-secondary">{{ translate('Track checklist completion for new hires') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/onboarding_checklist/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Recruitment → Onboarding Checklist') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Onboarding-Cheklist.png') }}" class="card-img-top"
                            alt="Onboarding Checklist screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to build structured onboarding plans for new employees.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="checklist-item" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Checklist Item') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Checklist items define the individual tasks included in the onboarding checklist.') }}
                    </p>
                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('Add tasks to an onboarding checklist') }}</li>
                        <li class="text-secondary">{{ translate('Set task status and completion dates') }}</li>
                        <li class="text-secondary">{{ translate('Ensure no onboarding step is missed') }}</li>
                    </ul>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/recruitment/checklist_item/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Recruitment → Checklist Item') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Checklist-Item.png') }}" class="card-img-top"
                            alt="Checklist Item screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to detail the required tasks for every onboarding checklist.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
