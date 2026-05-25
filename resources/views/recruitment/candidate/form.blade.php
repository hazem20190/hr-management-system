<div class="box">

    <div class="box-header with-border">
        <h4>
            <i class="ti ti-briefcase mr-1"></i>
            {{ translate('Applied Position') }}
        </h4>
    </div>
    <div class="box-body">
        <input type="hidden" name="job_posting_id" value="{{ $jobPosting->id }}">

        <div style="background:#f0f4ff;border-left:4px solid #5073ff;border-radius:6px;padding:16px 20px;">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <small class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px;">
                        <i class="ti ti-file-text mr-1"></i>{{ translate('Job Posting') }}
                    </small>
                    <p class="mb-0 mt-1" style="font-size:15px;font-weight:600;color:#2d3a5e;">
                        {{ $jobPosting->code }} — {{ $jobPosting->name }}
                    </p>
                </div>

                <div class="col-md-2 mb-3">
                    <small class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px;">
                        <i class="ti ti-building mr-1"></i>{{ translate('Branch') }}
                    </small>
                    <p class="mb-0 mt-1" style="font-size:14px;font-weight:600;color:#2d3a5e;">
                        {{ $jobPosting->branch?->name ?? '—' }}
                    </p>
                </div>

                <div class="col-md-2 mb-3">
                    <small class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px;">
                        <i class="ti ti-map-pin mr-1"></i>{{ translate('Location') }}
                    </small>
                    <p class="mb-0 mt-1" style="font-size:14px;font-weight:600;color:#2d3a5e;">
                        {{ $jobPosting->jobLocation?->name ?? '—' }}
                    </p>
                </div>

                <div class="col-md-2">
                    <small class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px;">
                        <i class="ti ti-tag mr-1"></i>{{ translate('Job Type') }}
                    </small>
                    <p class="mb-0 mt-1">
                        <span class="badge badge-light-primary"
                            style="font-size:12px;padding:5px 10px;border-radius:20px;">
                            {{ $jobPosting->jobType?->name ?? '—' }}
                        </span>
                    </p>
                </div>

                <div class="col-md-2">
                    <small class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.6px;">
                        <i class="ti ti-layout-grid mr-1"></i>{{ translate('Department') }}
                    </small>
                    <p class="mb-0 mt-1">
                        <span class="badge badge-light-primary"
                            style="font-size:12px;padding:5px 10px;border-radius:20px;">
                            {{ $jobPosting->department?->name ?? '—' }}
                        </span>
                    </p>
                </div>

            </div>
        </div>
    </div>

    <div class="box-header with-border">
        <h4>
            <i class="ti ti-user mr-1"></i>
            {{ translate('Contact Information') }}
        </h4>
    </div>
    <div class="box-body">
        <div class="row">

            <div class="col-md-4 mb-3">
                <label for="name">
                    <i class="ti ti-user mr-1"></i>
                    {{ translate('Name') }} <span class="text-danger">*</span>
                </label>
                <input type="text" id="name" name="name" class="form-control" required
                    placeholder="{{ translate('Enter your full name') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label for="email">
                    <i class="ti ti-mail mr-1"></i>
                    {{ translate('Email') }}
                </label>
                <input type="email" id="email" name="email" class="form-control"
                    placeholder="{{ translate('example@mail.com') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label for="phone">
                    <i class="ti ti-phone mr-1"></i>
                    {{ translate('Phone') }}
                </label>
                <input type="tel" id="phone" name="phone" class="form-control"
                    placeholder="{{ translate('e.g. +20 1xx xxx xxxx') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label for="address">
                    <i class="ti ti-home mr-1"></i>
                    {{ translate('Address') }}
                </label>
                <textarea name="address" id="address" rows="2" class="form-control"
                    placeholder="{{ translate('e.g. 123 Main Street, Suite 100') }}"></textarea>
            </div>

            <div class="col-md-4 mb-3">
                <label for="city">
                    <i class="ti ti-building-community mr-1"></i>
                    {{ translate('City') }}
                </label>
                <input type="text" name="city" id="city" class="form-control"
                    placeholder="{{ translate('e.g. Cairo') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label for="state">
                    <i class="ti ti-map mr-1"></i>
                    {{ translate('State') }}
                </label>
                <input type="text" name="state" id="state" class="form-control"
                    placeholder="{{ translate('e.g. Giza') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label for="country">
                    <i class="ti ti-world mr-1"></i>
                    {{ translate('Country') }} <span class="text-danger">*</span>
                </label>
                <input type="text" name="country" id="country" class="form-control" required
                    placeholder="{{ translate('e.g. Egypt') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label for="zip_code">
                    <i class="ti ti-mailbox mr-1"></i>
                    {{ translate('Zip Code') }}
                </label>
                <input type="text" name="zip_code" id="zip_code" class="form-control"
                    placeholder="{{ translate('e.g. 12511') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="candidate_source_id">
                    {{ translate('Candidate Source') }} <span class="text-danger">*</span>
                </label>
                <select name="candidate_source_id" class="form-control" id="candidate_source_id" required>
                    <option value="">-- {{ translate('Select Candidate Source') }} --</option>
                    @foreach ($candidateSources as $source)
                        <option value="{{ $source->id }}">{{ $source->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>



    <div class="box-header with-border">
        <h4>
            <i class="ti ti-chart-line mr-1"></i>
            {{ translate('Professional Information') }}
        </h4>
    </div>
    <div class="box-body">
        <div class="row">

            <div class="col-md-4 mb-3">
                <label for="experience">
                    <i class="ti ti-clock mr-1"></i>
                    {{ translate('Experience (Years)') }} <span class="text-danger">*</span>
                </label>
                <input type="number" id="experience" name="experience" min="0" step="0.5"
                    class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label for="current_salary">
                    <i class="ti ti-currency-dollar mr-1"></i>
                    {{ translate('Current Salary') }} <span class="text-danger">*</span>
                </label>
                <input type="number" id="current_salary" name="current_salary" min="0" step="0.01"
                    required class="form-control" placeholder="{{ translate('e.g. 3000.00') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label for="expected_salary">
                    <i class="ti ti-trending-up mr-1"></i>
                    {{ translate('Expected Salary') }} <span class="text-danger">*</span>
                </label>
                <input type="number" id="expected_salary" name="expected_salary" min="0" step="0.01"
                    required class="form-control" placeholder="{{ translate('e.g. 6000.00') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label for="notice_period">
                    <i class="ti ti-calendar-time mr-1"></i>
                    {{ translate('Notice Period (Days)') }}
                </label>
                <input type="number" id="notice_period" name="notice_period" min="1" step="1"
                    required class="form-control" placeholder="{{ translate('e.g. 30') }}">
            </div>

            @if ($jobPosting->gender)
                <div class="col-md-4 mb-3">
                    <label for="gender">
                        <i class="ti ti-gender-bigender mr-1"></i>
                        {{ translate('Gender') }} <span class="text-danger">*</span>
                    </label>
                    <select name="gender" id="gender" class="form-control" required>
                        <option value="">-- {{ translate('Select') }} --</option>
                        <option value="male">{{ translate('Male') }}</option>
                        <option value="female">{{ translate('Female') }}</option>
                    </select>
                </div>
            @endif
            @if ($jobPosting->date_of_birth)
                <div class="col-md-4 mb-3">
                    <label for="date_of_birth">
                        <i class="ti ti-cake mr-1"></i>
                        {{ translate('Date of Birth') }} <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" required>
                </div>
            @endif

            <div class="col-md-4 mb-3">
                <label for="document_path">
                    <i class="ti ti-paperclip mr-1"></i>
                    {{ translate('Documents') }}
                </label>
                <div class="custom-file">
                    <input type="file" name="document_path" id="document_path" class="custom-file-input"
                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                    <label class="custom-file-label" for="document_path">
                        {{ translate('Select document file...') }}
                    </label>
                </div>
            </div>

        </div>
    </div>


    @if ($jobPosting->questions->isNotEmpty())
        <div class="box-header with-border">
            <h4>
                <i class="ti ti-help-circle mr-1"></i>
                {{ translate('Screening Questions') }}
            </h4>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-12">
                    @foreach ($jobPosting->questions as $question)
                        <div class="form-group">
                            <label for="question-{{ $question->id }}">
                                <span class="badge badge-secondary mr-1"></span>
                                {{ translate($question->question) }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="answers[{{ $question->id }}]"
                                id="question-{{ $question->id }}" class="form-control" required
                                placeholder="{{ translate('Your answer...') }}">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if ($jobPosting->terms_and_conditions)
        <div class="box-body">
            <div class="row">
                <div class="col-12 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="terms_and_conditions"
                            id="terms_and_conditions" value="1" @checked(optional($candidate)->terms_and_conditions)>
                        <label class="form-check-label" for="terms_and_conditions">
                            <i class="ti ti-shield-check mr-1"></i>
                            {{ translate('I agree to the Terms and Conditions') }}
                            <span class="text-danger">*</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
