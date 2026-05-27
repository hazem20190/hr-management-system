@extends('theme.main')
@section('css')
@endsection
@section('content')
    <div class="card-box pt-0" id="filter_div">
        <div class="card-body row menu-list" id="sidebar-menu" style="min-height:75vh">
            <div class="col-sm-3 ">
                <ul class="metismenu report_menu" id="side-menu">

                    <li>
                        <a href="{{ route('recruitment.job_category.list') }}" class="nav_link">
                            {{ translate('Job Category') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.job_type.list') }}" class="nav_link">
                            {{ translate('Job Type') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.job_location.list') }}" class="nav_link">
                            {{ translate('Job Location') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.question.list') }}" class="nav_link">
                            {{ translate('Question') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.job_posting.list') }}" class="nav_link">
                            {{ translate('Job Posting') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.candidate_source.list') }}" class="nav_link">
                            {{ translate('Candidate Source') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.candidate.list') }}" class="nav_link">
                            {{ translate('Candidate') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.candidate_assessment.list') }}" class="nav_link">
                            {{ translate('Candidate Assessment') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.interview_type.list') }}" class="nav_link">
                            {{ translate('Interview Type') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.interview_round.list') }}" class="nav_link">
                            {{ translate('Interview Round') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.interview.list') }}" class="nav_link">
                            {{ translate('Interview') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.interview_feedback.list') }}" class="nav_link">
                            {{ translate('Interview Feedback') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.onboarding_checklist.list') }}" class="nav_link">
                            {{ translate('Onboarding Checklist') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.checklist_item.list') }}" class="nav_link">
                            {{ translate('Checklist Item') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('recruitment.candidate_onboarding.list') }}" class="nav_link">
                            {{ translate('Candidate Onboarding') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>

    </div>
@endsection
