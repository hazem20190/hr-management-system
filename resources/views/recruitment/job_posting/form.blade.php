<style>
    .tags-wrapper {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        padding: 6px 8px;
        min-height: 38px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
        cursor: text;
        background: #fff;
    }

    .tags-wrapper:focus-within {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .tag-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #e9ecef;
        color: #343a40;
        font-size: 13px;
        padding: 2px 8px;
        border-radius: 0.25rem;
    }

    .tag-badge button {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        color: #6c757d;
        font-size: 14px;
        line-height: 1;
    }

    #skills-input {
        border: none;
        outline: none;
        flex: 1;
        min-width: 180px;
        font-size: 14px;
        background: transparent;
    }
</style>

<div class="box">
    <div class="box-header">
        <h4> <i class="ti ti-briefcase" aria-hidden="true"></i> Basic Information</h4>
    </div>
    <div class="box-body">
        <div class="row">

            <div class="col-md-4 mb-3">
                <label for="name">{{ translate('Job Title') }} <span class="text-danger">*</span> </label>
                <input type="text" id="name" name="name" class="form-control" required
                    placeholder="Enter job title">
            </div>

            <div class="col-md-4 mb-3">
                <label for="job_type_id">{{ translate('Job Type') }} <span class="text-danger">*</span> </label>
                <select name="job_type_id" id="job_type_id" class="form-control">
                    <option value="">-- Select Job Type --</option>
                    @foreach ($jobTypes as $jobType)
                        <option value="{{ $jobType->id }}">{{ $jobType->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="job_location_id">{{ translate('Job Location') }} <span class="text-danger">*</span>
                </label>
                <select name="job_location_id" id="job_location_id" class="form-control">
                    <option value="">-- Select Job Location --</option>
                    @foreach ($jobLocations as $joblocation)
                        <option value="{{ $joblocation->id }}">{{ $joblocation->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="branch_id">{{ translate('Branch') }} <span class="text-danger">*</span> </label>
                <select name="branch_id" id="branch_id" class="form-control">
                    <option value="">-- Select Branch --</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="department_id">{{ translate('Department') }}</label>
                <select name="department_id" id="department_id" class="form-control">
                    <option value="">-- Select Department --</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" data-branch="{{ $department->branch_id }}">
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>{{ translate('Priority') }} <span class="text-danger">*</span></label>
                <select name="priority" class="form-control" required>
                    <option value="low" @selected(optional($jobPosting)->priority == 'low')>{{ translate('Low') }}</option>
                    <option value="medium" @selected(optional($jobPosting)->priority == 'medium')>{{ translate('Medium') }}</option>
                    <option value="high" @selected(optional($jobPosting)->priority == 'high')>{{ translate('High') }}</option>
                </select>
            </div>

            <div class="col-md-12 mb-3 form-group">
                <label for="skills-input">
                    {{ translate('Required Skills') }} <span class="text-danger">*</span>
                </label>
                <div class="tags-wrapper" id="tags-wrapper">
                    <input id="skills-input" type="text" placeholder="Type a skill and press Enter">
                    <input type="hidden" name="skills[]" id="skills-hidden"
                        value="{{ optional($jobPosting)->skills ? json_encode($jobPosting->skills) : '[]' }}">
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="start_date">
                    {{ translate('Start Date') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                    </div>
                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="end_date">
                    {{ translate('Application Deadline') }} <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"> <i class="mdi mdi-calendar"></i></span>
                    </div>
                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                </div>
            </div>

            {{-- <div class="col-md-4 mb-3">
                <label>{{ translate('Job Application') }} <span class="text-danger">*</span></label>
                <select name="job_application" class="form-control" required>
                    <option value="existing_link" @selected(optional($jobPosting)->job_application == 'existing_link')>{{ translate('Existing Link') }}
                    </option>
                    <option value="custom_link" @selected(optional($jobPosting)->job_application == 'custom_link')>{{ translate('Custom Link') }}</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="application_url">{{ translate('Application Url') }} <span class="text-danger">*</span>
                </label>
                <input type="text" id="application_url" name="application_url" class="form-control" required
                    placeholder="Enter Application Url">
            </div> --}}

            <div class="col-md-4 mb-3">
                <label>{{ translate('Job Application') }} <span class="text-danger">*</span></label>
                <select name="job_application" id="job_application" class="form-control" required>
                    <option value="existing_link" @selected(optional($jobPosting)->job_application == 'existing_link')>{{ translate('Existing Link') }}
                    </option>
                    <option value="custom_link" @selected(optional($jobPosting)->job_application == 'custom_link')>{{ translate('Custom Link') }}</option>
                </select>
            </div>

            <div class="col-md-4 mb-3" id="application_url_wrapper">
                <label for="application_url">{{ translate('Application Url') }} <span
                        class="text-danger">*</span></label>
                <input type="text" id="application_url" name="application_url" class="form-control"
                    placeholder="Enter Application Url" value="{{ optional($jobPosting)->application_url }}">
            </div>

            <div class="col-md-4 mb-3">
                <label for="number_of_positions">{{ translate('Number Of Positions') }}</label>
                <input type="number" id="number_of_positions" name="number_of_positions" class="form-control"
                    step="1" value="1" min="1">
            </div>

            <div class="col-md-4 mb-3" style="justify-content: flex-end; padding-top: 30px">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" value="1" name="featured_job"
                        id="featured_job" @checked(optional($jobPosting)->featured_job)>
                    <label class="form-check-label" for="featured_job">{{ translate('Featured Job') }}</label>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="box">
    <div class="box-header">
        <h4> <i class="mdi mdi-cash" aria-hidden="true"></i> Experience & Salary</h4>
    </div>
    <div class="box-body">
        <div class="row">

            <div class="col-md-6 mb-3">
                <label for="min_experience">{{ translate('Min Experience (Years)') }} <span
                        class="text-danger">*</span></label>
                <input type="number" id="min_experience" name="min_experience" value="0" min="0"
                    class="form-control" step="0.01">
            </div>

            <div class="col-md-6 mb-3">
                <label for="max_experience">{{ translate('Max Experience (Years)') }} <span
                        class="text-danger">*</span></label>
                <input type="number" id="max_experience" name="max_experience" min="0" class="form-control"
                    step="0.01" placeholder="e.g. 5">
            </div>
        </div>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label for="min_salary">{{ translate('Min Salary') }} <span class="text-danger">*</span> </label>
                <input type="number" id="min_salary" name="min_salary" min="0" class="form-control"
                    step="0.01" placeholder="e.g. 3000.00">
            </div>

            <div class="col-md-6 mb-3">
                <label for="max_salary">{{ translate('Max Salary') }} <span class="text-danger">*</span> </label>
                <input type="number" id="max_salary" name="max_salary" min="0" class="form-control"
                    step="0.01" placeholder="e.g. 6000.00">
            </div>
        </div>
    </div>
</div>

<div class="box">
    <div class="box-header">
        <h4> <i class="mdi mdi-file-document-outline" aria-hidden="true"></i> Job Details</h4>
    </div>
    <div class="box-body">
        <div class="row">

            <div class="col-md-12 mb-3">
                <label class="form-label" for="description">
                    {{ translate('Job Description') }}
                </label>
                <textarea name="description" rows="4" class="form-control" id="description" required></textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label" for="requirements">
                    {{ translate('Requirements') }}
                </label>
                <textarea name="requirements" rows="4" class="form-control" id="requirements" required></textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label" for="benefits">
                    {{ translate('Benefits') }}
                </label>
                <textarea name="benefits" rows="4" class="form-control" id="benefits" required></textarea>
            </div>

        </div>
    </div>
</div>

<div class="box">
    <div class="box-body">
        <div class="row">
            <div class="col-12 mb-3">
                <div class="border rounded p-2">
                    @foreach ($questions as $question)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="questions[]"
                                id="question-{{ $question->id }}" value="{{ $question->id }}"
                                @checked(optional($jobPosting)->questions?->contains($question->id))>
                            <label class="form-check-label" for="question-{{ $question->id }}">
                                {{ translate($question->question) }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="box">
            <div class="box-header">
                <h4><i class="mdi mdi-account-question-outline"></i> Need to Ask?</h4>
            </div>
            <div class="box-body">
                <div class="border rounded p-2">

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="gender" id="gender"
                            value="1" @checked(optional($jobPosting)->gender)>
                        <label class="form-check-label" for="gender">
                            {{ translate('Gender') }}
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="date_of_birth" id="date_of_birth"
                            value="1" @checked(optional($jobPosting)->date_of_birth)>
                        <label class="form-check-label" for="date_of_birth">
                            {{ translate('Date Of Birth') }}
                        </label>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="box">
            <div class="box-header">
                <h4><i class="mdi mdi-eye-outline"></i> Need to Show Option?</h4>
            </div>
            <div class="box-body">
                <div class="border rounded p-2">

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="cover_letter" id="cover_letter"
                            value="1" @checked(optional($jobPosting)->cover_letter)>
                        <label class="form-check-label" for="cover_letter">
                            {{ translate('Cover Letter') }}
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="terms_and_conditions"
                            id="terms_and_conditions" value="1" @checked(optional($jobPosting)->terms_and_conditions)>
                        <label class="form-check-label" for="terms_and_conditions">
                            {{ translate('Terms And Conditions') }}
                        </label>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const allDepartments = document.querySelectorAll('#department_id option[data-branch]');

    document.getElementById('branch_id').addEventListener('change', function() {
        const branchId = this.value;

        allDepartments.forEach(opt => {
            opt.style.display = (!branchId || opt.dataset.branch === branchId) ? '' : 'none';
        });

        document.getElementById('department_id').value = '';

    });

    document.getElementById('department_id').addEventListener('change', function() {
        const departmentId = this.value;

    });
</script>

<script>
    const input = document.getElementById('skills-input');
    const wrapper = document.getElementById('tags-wrapper');
    const hidden = document.getElementById('skills-hidden');
    // let skills = [];
    let skills = JSON.parse(hidden.value || '[]');

    function render() {
        wrapper.querySelectorAll('.tag-badge').forEach(el => el.remove());
        skills.forEach((skill, i) => {
            const badge = document.createElement('span');
            badge.className = 'tag-badge';
            badge.innerHTML = `${skill}<button type="button">×</button>`;
            badge.querySelector('button').addEventListener('click', () => {
                skills.splice(i, 1);
                render();
            });
            wrapper.insertBefore(badge, input);
        });
        hidden.value = JSON.stringify(skills);
    }

    input.addEventListener('keydown', e => {
        if ((e.key === 'Enter' || e.key === ',') && input.value.trim()) {
            e.preventDefault();
            const val = input.value.replace(',', '').trim();
            if (val && !skills.includes(val)) {
                skills.push(val);
                render();
            }
            input.value = '';
        }
        if (e.key === 'Backspace' && !input.value && skills.length) {
            skills.pop();
            render();
        }
    });

    wrapper.addEventListener('click', () => input.focus());
</script>

<script>
    const jobApplication = document.getElementById('job_application');
    const urlWrapper = document.getElementById('application_url_wrapper');
    const urlInput = document.getElementById('application_url');

    function toggleUrlField() {
        const isCustom = jobApplication.value === 'custom_link';
        urlWrapper.style.display = isCustom ? '' : 'none';
        urlInput.required = isCustom;
    }

    jobApplication.addEventListener('change', toggleUrlField);
    toggleUrlField(); // تطبيق عند تحميل الصفحة
</script>
