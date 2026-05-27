<?php

use App\Http\Controllers\recruitment\CandidateAssessmentController;
use App\Http\Controllers\recruitment\CandidateController;
use App\Http\Controllers\recruitment\CandidateOnboardingController;
use App\Http\Controllers\recruitment\CandidateSourceController;
use App\Http\Controllers\recruitment\ChecklistItemController;
use App\Http\Controllers\recruitment\InterviewController;
use App\Http\Controllers\recruitment\InterviewFeedbackController;
use App\Http\Controllers\recruitment\InterviewRoundController;
use App\Http\Controllers\recruitment\InterviewTypesController;
use App\Http\Controllers\recruitment\JobCategoryController;
use App\Http\Controllers\recruitment\JobLocationController;
use App\Http\Controllers\recruitment\JobPostingController;
use App\Http\Controllers\recruitment\JobTypeController;
use App\Http\Controllers\recruitment\OnboardingChecklistController;
use App\Http\Controllers\recruitment\QuestionController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'recruitment', 'as' => 'recruitment.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('recruitment.menu');
        })->name('menu');


        // job_category
        Route::group(['prefix' => 'job_category', 'as' => 'job_category.'], function () {
            Route::get('list', [JobCategoryController::class, 'list'])->name('list');
            Route::get('table', [JobCategoryController::class, 'table'])->name('table');
            Route::post('store', [JobCategoryController::class, 'store'])->name('store');
            Route::get('form', [JobCategoryController::class, 'form'])->name('form');
            Route::get('edit/{id}', [JobCategoryController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [JobCategoryController::class, 'update'])->name('update');
            Route::post('delete/{id}', [JobCategoryController::class, 'delete'])->name('delete');
            Route::get('search', [JobCategoryController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [JobCategoryController::class, 'search_results'])->name('search_results');
        });

        // job_type
        Route::group(['prefix' => 'job_type', 'as' => 'job_type.'], function () {
            Route::get('list', [JobTypeController::class, 'list'])->name('list');
            Route::get('table', [JobTypeController::class, 'table'])->name('table');
            Route::post('store', [JobTypeController::class, 'store'])->name('store');
            Route::get('form', [JobTypeController::class, 'form'])->name('form');
            Route::get('edit/{id}', [JobTypeController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [JobTypeController::class, 'update'])->name('update');
            Route::post('delete/{id}', [JobTypeController::class, 'delete'])->name('delete');
            Route::get('search', [JobTypeController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [JobTypeController::class, 'search_results'])->name('search_results');
        });

        // job_location
        Route::group(['prefix' => 'job_location', 'as' => 'job_location.'], function () {
            Route::get('list', [JobLocationController::class, 'list'])->name('list');
            Route::get('table', [JobLocationController::class, 'table'])->name('table');
            Route::post('store', [JobLocationController::class, 'store'])->name('store');
            Route::get('form', [JobLocationController::class, 'form'])->name('form');
            Route::get('edit/{id}', [JobLocationController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [JobLocationController::class, 'update'])->name('update');
            Route::post('delete/{id}', [JobLocationController::class, 'delete'])->name('delete');
            Route::get('search', [JobLocationController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [JobLocationController::class, 'search_results'])->name('search_results');
        });

        // question
        Route::group(['prefix' => 'question', 'as' => 'question.'], function () {
            Route::get('list', [QuestionController::class, 'list'])->name('list');
            Route::get('table', [QuestionController::class, 'table'])->name('table');
            Route::post('store', [QuestionController::class, 'store'])->name('store');
            Route::get('form', [QuestionController::class, 'form'])->name('form');
            Route::get('edit/{id}', [QuestionController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [QuestionController::class, 'update'])->name('update');
            Route::post('delete/{id}', [QuestionController::class, 'delete'])->name('delete');
            Route::get('search', [QuestionController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [QuestionController::class, 'search_results'])->name('search_results');
        });

        // job_posting
        Route::group(['prefix' => 'job_posting', 'as' => 'job_posting.'], function () {
            Route::get('list', [JobPostingController::class, 'list'])->name('list');
            Route::get('table', [JobPostingController::class, 'table'])->name('table');
            Route::post('store', [JobPostingController::class, 'store'])->name('store');
            Route::get('form', [JobPostingController::class, 'form'])->name('form');
            Route::get('edit/{id}', [JobPostingController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [JobPostingController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [JobPostingController::class, 'update_status'])->name('update_status');
            Route::post('delete/{id}', [JobPostingController::class, 'delete'])->name('delete');
            Route::get('search', [JobPostingController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [JobPostingController::class, 'search_results'])->name('search_results');
        });

        // candidate
        Route::group(['prefix' => 'candidate', 'as' => 'candidate.'], function () {
            Route::get('list', [CandidateController::class, 'list'])->name('list');
            Route::get('table', [CandidateController::class, 'table'])->name('table');
            Route::post('store', [CandidateController::class, 'store'])->name('store');
            Route::get('form/{jobId?}', [CandidateController::class, 'form'])->name('form');
            Route::get('edit/{id}', [CandidateController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [CandidateController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [CandidateController::class, 'update_status'])->name('update_status');
            Route::post('employee_converted/{id}', [CandidateController::class, 'employee_converted'])->name('employee_converted');
            Route::post('delete/{id}', [CandidateController::class, 'delete'])->name('delete');
            Route::get('search', [CandidateController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [CandidateController::class, 'search_results'])->name('search_results');
        });


        // candidate_source
        Route::group(['prefix' => 'candidate_source', 'as' => 'candidate_source.'], function () {
            Route::get('list', [CandidateSourceController::class, 'list'])->name('list');
            Route::get('table', [CandidateSourceController::class, 'table'])->name('table');
            Route::post('store', [CandidateSourceController::class, 'store'])->name('store');
            Route::get('form', [CandidateSourceController::class, 'form'])->name('form');
            Route::get('edit/{id}', [CandidateSourceController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [CandidateSourceController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [CandidateSourceController::class, 'update_status'])->name('update_status');
            Route::post('delete/{id}', [CandidateSourceController::class, 'delete'])->name('delete');
            Route::get('search', [CandidateSourceController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [CandidateSourceController::class, 'search_results'])->name('search_results');
        });

        // candidate_assessment
        Route::group(['prefix' => 'candidate_assessment', 'as' => 'candidate_assessment.'], function () {
            Route::get('list', [CandidateAssessmentController::class, 'list'])->name('list');
            Route::get('table', [CandidateAssessmentController::class, 'table'])->name('table');
            Route::post('store', [CandidateAssessmentController::class, 'store'])->name('store');
            Route::get('form', [CandidateAssessmentController::class, 'form'])->name('form');
            Route::get('edit/{id}', [CandidateAssessmentController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [CandidateAssessmentController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [CandidateAssessmentController::class, 'update_status'])->name('update_status');
            Route::post('delete/{id}', [CandidateAssessmentController::class, 'delete'])->name('delete');
            Route::get('search', [CandidateAssessmentController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [CandidateAssessmentController::class, 'search_results'])->name('search_results');
        });

        // interview_type
        Route::group(['prefix' => 'interview_type', 'as' => 'interview_type.'], function () {
            Route::get('list', [InterviewTypesController::class, 'list'])->name('list');
            Route::get('table', [InterviewTypesController::class, 'table'])->name('table');
            Route::post('store', [InterviewTypesController::class, 'store'])->name('store');
            Route::get('form', [InterviewTypesController::class, 'form'])->name('form');
            Route::get('edit/{id}', [InterviewTypesController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [InterviewTypesController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [InterviewTypesController::class, 'update_status'])->name('update_status');
            Route::post('delete/{id}', [InterviewTypesController::class, 'delete'])->name('delete');
            Route::get('search', [InterviewTypesController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [InterviewTypesController::class, 'search_results'])->name('search_results');
        });

        // interview_round
        Route::group(['prefix' => 'interview_round', 'as' => 'interview_round.'], function () {
            Route::get('list', [InterviewRoundController::class, 'list'])->name('list');
            Route::get('table', [InterviewRoundController::class, 'table'])->name('table');
            Route::post('store', [InterviewRoundController::class, 'store'])->name('store');
            Route::get('form', [InterviewRoundController::class, 'form'])->name('form');
            Route::get('edit/{id}', [InterviewRoundController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [InterviewRoundController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [InterviewRoundController::class, 'update_status'])->name('update_status');
            Route::post('delete/{id}', [InterviewRoundController::class, 'delete'])->name('delete');
            Route::get('search', [InterviewRoundController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [InterviewRoundController::class, 'search_results'])->name('search_results');
        });

        // interview
        Route::group(['prefix' => 'interview', 'as' => 'interview.'], function () {
            Route::get('list', [InterviewController::class, 'list'])->name('list');
            Route::get('table', [InterviewController::class, 'table'])->name('table');
            Route::post('store', [InterviewController::class, 'store'])->name('store');
            Route::get('form', [InterviewController::class, 'form'])->name('form');
            Route::get('edit/{id}', [InterviewController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [InterviewController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [InterviewController::class, 'update_status'])->name('update_status');
            Route::post('delete/{id}', [InterviewController::class, 'delete'])->name('delete');
            Route::get('search', [InterviewController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [InterviewController::class, 'search_results'])->name('search_results');
        });

        // interview_feedback
        Route::group(['prefix' => 'interview_feedback', 'as' => 'interview_feedback.'], function () {
            Route::get('list', [InterviewFeedbackController::class, 'list'])->name('list');
            Route::get('table', [InterviewFeedbackController::class, 'table'])->name('table');
            Route::post('store', [InterviewFeedbackController::class, 'store'])->name('store');
            Route::get('form', [InterviewFeedbackController::class, 'form'])->name('form');
            Route::get('edit/{id}', [InterviewFeedbackController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [InterviewFeedbackController::class, 'update'])->name('update');
            Route::post('delete/{id}', [InterviewFeedbackController::class, 'delete'])->name('delete');
            Route::get('search', [InterviewFeedbackController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [InterviewFeedbackController::class, 'search_results'])->name('search_results');
        });

        // onboarding_checklist
        Route::group(['prefix' => 'onboarding_checklist', 'as' => 'onboarding_checklist.'], function () {
            Route::get('list', [OnboardingChecklistController::class, 'list'])->name('list');
            Route::get('table', [OnboardingChecklistController::class, 'table'])->name('table');
            Route::post('store', [OnboardingChecklistController::class, 'store'])->name('store');
            Route::get('form', [OnboardingChecklistController::class, 'form'])->name('form');
            Route::get('edit/{id}', [OnboardingChecklistController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [OnboardingChecklistController::class, 'update'])->name('update');
            Route::post('delete/{id}', [OnboardingChecklistController::class, 'delete'])->name('delete');
            Route::get('search', [OnboardingChecklistController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [OnboardingChecklistController::class, 'search_results'])->name('search_results');
        });

        // checklist_item
        Route::group(['prefix' => 'checklist_item', 'as' => 'checklist_item.'], function () {
            Route::get('list', [ChecklistItemController::class, 'list'])->name('list');
            Route::get('table', [ChecklistItemController::class, 'table'])->name('table');
            Route::post('store', [ChecklistItemController::class, 'store'])->name('store');
            Route::get('form', [ChecklistItemController::class, 'form'])->name('form');
            Route::get('edit/{id}', [ChecklistItemController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [ChecklistItemController::class, 'update'])->name('update');
            Route::post('delete/{id}', [ChecklistItemController::class, 'delete'])->name('delete');
            Route::get('search', [ChecklistItemController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [ChecklistItemController::class, 'search_results'])->name('search_results');
        });

        // candidate_onboarding
        Route::group(['prefix' => 'candidate_onboarding', 'as' => 'candidate_onboarding.'], function () {
            Route::get('list', [CandidateOnboardingController::class, 'list'])->name('list');
            Route::get('table', [CandidateOnboardingController::class, 'table'])->name('table');
            Route::post('store', [CandidateOnboardingController::class, 'store'])->name('store');
            Route::get('form', [CandidateOnboardingController::class, 'form'])->name('form');
            Route::get('edit/{id}', [CandidateOnboardingController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [CandidateOnboardingController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [CandidateOnboardingController::class, 'update_status'])->name('update_status');
            Route::post('delete/{id}', [CandidateOnboardingController::class, 'delete'])->name('delete');
            Route::get('search', [CandidateOnboardingController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [CandidateOnboardingController::class, 'search_results'])->name('search_results');
        });
    }
);